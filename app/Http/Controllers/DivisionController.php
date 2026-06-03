<?php

namespace App\Http\Controllers;

use App\Models\Division;
use Illuminate\Http\Request;

class DivisionController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:divisions,name'],
        ]);

        Division::create($validated);

        return redirect()
            ->route('home')
            ->with('success', 'Division added successfully.');
    }

    public function show(Division $division)
    {
        $users = $division->users()->orderBy('name')->get();

        return view('divisions.show', compact('division', 'users'));
    }

    public function destroy(Division $division)
    {
        $name = $division->name;
        $division->delete();

        return redirect()
            ->route('home')
            ->with('success', "\"{$name}\" division deleted.");
    }
}
