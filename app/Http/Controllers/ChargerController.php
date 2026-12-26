<?php

namespace App\Http\Controllers;

use App\Models\Charger;

class ChargerController extends Controller
{
    public function index()
    {
        return view('home', ['chargers' => Charger::public()->orderBy('name')->get()]);
    }

    public function show(string $slug)
    {
        return view('charger', ['charger' => Charger::public()->where('slug', $slug)->firstOrFail()]);
    }
}
