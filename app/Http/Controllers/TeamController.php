<?php

namespace App\Http\Controllers;

use App\Models\Charger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class TeamController extends Controller
{
    public function index()
    {
        $chargers = Charger::orderBy('name')->get();

        return view('team.index', [
            'chargers' => $chargers,
            'counts' => [
                'all' => $chargers->count(),
                'to_call' => $chargers->whereIn('status', ['not_checked', 'no_answer'])->count(),
                'working' => $chargers->where('status', 'working')->count(),
                'trial' => $chargers->where('trial', 'yes')->count(),
            ],
        ]);
    }

    public function create()
    {
        return view('team.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'address' => ['required', 'string', 'max:250'],
            'city' => ['required', 'string', 'max:60'],
        ]);
        $slug = Str::slug($data['name'].' '.$data['city']);
        if ($slug === '' || Charger::where('slug', $slug)->exists()) {
            throw ValidationException::withMessages(['name' => 'This charger is already on the list, or the name has no English letters. Use a different name, such as one with the area added.']);
        }
        $charger = Charger::create($data + ['slug' => $slug, 'source_note' => 'Added by your team. Not from the NEECA list.']);

        return redirect()->route('team.edit', $charger);
    }

    public function edit(Charger $charger)
    {
        return view('team.edit', ['charger' => $charger->load('calls.user')]);
    }

    public function update(Request $request, Charger $charger)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(Charger::STATUSES))],
            'trial' => ['required', Rule::in(array_keys(Charger::TRIALS))],
            'phone' => ['nullable', 'string', 'max:30', 'regex:/^[\d\s()+\-]{5,}$/'],
            'contact_name' => ['nullable', 'string', 'max:100'],
            'location' => ['nullable', 'string', 'max:1000'],
            'plugs' => ['nullable', 'string', 'max:100'],
            'power' => ['nullable', 'string', 'max:60'],
            'price_per_kwh' => ['nullable', 'numeric', 'min:0', 'max:1000'],
            'hours' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ], ['phone.regex' => 'Enter a phone number using digits only, for example 0300 1234567.']);

        $charger->fill(collect($data)->except(['location', 'notes', 'phone'])->all());
        $charger->phone = Charger::normalisePhone($data['phone'] ?? null);

        if (filled($data['location'] ?? null)) {
            $point = Charger::parseCoordinates($data['location']);
            if (! $point) {
                throw ValidationException::withMessages(['location' => 'We could not read a place in Pakistan from this. Paste the numbers from Google Maps, for example 31.5204, 74.3587. Short links do not work.']);
            }
            [$charger->latitude, $charger->longitude] = $point;
            $charger->location_accuracy = 'exact';
        }

        if ($charger->status === 'working' && ! $charger->hasExactLocation()) {
            throw ValidationException::withMessages(['location' => 'Add the exact location before marking this charger as working. Drivers will be sent there.']);
        }

        if (in_array($charger->status, Charger::CONFIRMED, true)) {
            $charger->checked_at = now();
        }

        DB::transaction(function () use ($charger, $request, $data) {
            $charger->save();
            $charger->calls()->create([
                'user_id' => $request->user()->id,
                'status' => $charger->status,
                'trial' => $charger->trial,
                'notes' => $data['notes'] ?? null,
            ]);
        });

        return redirect()->route('team.index')->with('saved', "Saved {$charger->name}.");
    }
}
