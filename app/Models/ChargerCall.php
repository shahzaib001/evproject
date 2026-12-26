<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ChargerCall extends Model
{
    protected $guarded = ['id'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function statusLabel(): string
    {
        return Charger::STATUSES[$this->status] ?? $this->status;
    }

    public function trialLabel(): string
    {
        return Charger::TRIALS[$this->trial] ?? $this->trial;
    }
}
