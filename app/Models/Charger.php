<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Charger extends Model
{
    public const STATUSES = [
        'not_checked' => 'Not checked yet',
        'working' => 'Working',
        'not_working' => 'Not working',
        'not_built' => 'Not built yet',
        'private' => 'Not open to the public',
        'closed' => 'Closed',
        'no_answer' => 'No answer',
    ];

    public const TRIALS = [
        'not_asked' => 'Not asked yet',
        'yes' => 'Yes, will join',
        'maybe' => 'Maybe, call again',
        'no' => 'No',
    ];

    /** Results that come from actually learning the charger's state. */
    public const CONFIRMED = ['working', 'not_working', 'not_built', 'private', 'closed'];

    /** A check older than this is no longer shown to drivers. */
    public const CHECK_VALID_DAYS = 90;

    protected $guarded = ['id'];

    protected $casts = [
        'registrations' => 'array',
        'registered_until' => 'date',
        'checked_at' => 'datetime',
        'latitude' => 'float',
        'longitude' => 'float',
        'price_per_kwh' => 'float',
    ];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function calls(): HasMany
    {
        return $this->hasMany(ChargerCall::class)->latest('id');
    }

    /** The only chargers a driver may ever see. */
    public function scopePublic(Builder $query): void
    {
        $query->where('status', 'working')
            ->where('location_accuracy', 'exact')
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->where('checked_at', '>=', now()->subDays(self::CHECK_VALID_DAYS));
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    public function trialLabel(): string
    {
        return self::TRIALS[$this->trial] ?? $this->trial;
    }

    public function priceLabel(): ?string
    {
        return $this->price_per_kwh ? 'PKR '.rtrim(rtrim(number_format($this->price_per_kwh, 2), '0'), '.').' per unit' : null;
    }

    public function checkedLabel(): string
    {
        $days = (int) $this->checked_at->copy()->startOfDay()->diffInDays(now()->startOfDay());

        return match ($days) {
            0 => 'Checked today',
            1 => 'Checked yesterday',
            default => "Checked {$days} days ago",
        };
    }

    public function hasExactLocation(): bool
    {
        return $this->location_accuracy === 'exact' && $this->latitude !== null;
    }

    public function searchUrl(): string
    {
        return 'https://www.google.com/maps/search/?api=1&query='.rawurlencode("{$this->name}, {$this->address}, {$this->city}, Pakistan");
    }

    public function directionsUrl(): string
    {
        return $this->hasExactLocation()
            ? "https://www.google.com/maps/dir/?api=1&destination={$this->latitude},{$this->longitude}"
            : $this->searchUrl();
    }

    public function whatsappUrl(): ?string
    {
        return $this->phone && preg_match('/^\+923\d{9}$/', $this->phone)
            ? 'https://wa.me/'.ltrim($this->phone, '+')
            : null;
    }

    /** Turns 0300 1234567 or 0092... into +92...; leaves short helplines as typed. */
    public static function normalisePhone(?string $phone): ?string
    {
        $digits = preg_replace('/\D/', '', $phone ?? '');
        if ($digits === '') {
            return null;
        }
        if (str_starts_with($digits, '0092')) {
            return '+'.substr($digits, 2);
        }
        if (str_starts_with($digits, '92') && strlen($digits) >= 11) {
            return '+'.$digits;
        }
        if (str_starts_with($digits, '0800')) {
            return $digits;
        }

        return str_starts_with($digits, '0') ? '+92'.substr($digits, 1) : $digits;
    }

    /** Reads "31.52, 74.35" or a full Google Maps link. Returns null outside Pakistan. */
    public static function parseCoordinates(?string $text): ?array
    {
        $n = '(-?\d{1,3}\.\d+)';
        foreach (["/!3d{$n}!4d{$n}/", "/@{$n},{$n}/", "/{$n}\s*(?:,|%2C)\s*\+?{$n}/i"] as $pattern) {
            if (preg_match($pattern, $text ?? '', $m)) {
                [$lat, $lng] = [(float) $m[1], (float) $m[2]];

                return $lat >= 23.5 && $lat <= 37.2 && $lng >= 60.8 && $lng <= 77.9 ? [$lat, $lng] : null;
            }
        }

        return null;
    }
}
