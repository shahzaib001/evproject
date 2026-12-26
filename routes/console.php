<?php

use App\Models\Charger;
use App\Models\User;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Str;

Artisan::command('team:add {email} {name}', function (string $email, string $name) {
    $password = $this->secret('Password (12 characters or more)');
    if (strlen((string) $password) < 12) {
        $this->error('Use at least 12 characters.');

        return 1;
    }
    User::updateOrCreate(['email' => $email], ['name' => $name, 'password' => $password]);
    $this->info("{$name} can now log in.");
})->purpose('Add a team member, or reset their password');

Artisan::command('chargers:import {file=database/data/lahore.json}', function (string $file) {
    $rows = json_decode(file_get_contents(base_path($file)), true, flags: JSON_THROW_ON_ERROR);
    $added = 0;
    foreach ($rows as $row) {
        // Existing chargers are left alone, so an import never overwrites call results.
        $charger = Charger::firstOrCreate(['slug' => Str::slug($row['name'].' '.$row['city'])], $row);
        $added += $charger->wasRecentlyCreated ? 1 : 0;
    }
    $this->info("Added {$added}. Already there: ".(count($rows) - $added).'.');
})->purpose('Add chargers from the official NEECA list');
