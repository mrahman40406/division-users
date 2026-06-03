<?php

namespace App\Http\Controllers;

use App\Models\Division;
use App\Models\DivisionUser;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DivisionUserController extends Controller
{
    public function create()
    {
        $divisions = Division::orderBy('name')->get();

        return view('users.create', compact('divisions'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'division_id' => ['required', 'exists:divisions,id'],
            'name' => ['required', 'string', 'max:255'],
            'user_id' => ['required', 'string', 'max:255'],
            'remarks' => ['nullable', 'string', 'max:1000'],
        ]);

        $exists = DivisionUser::where('division_id', $validated['division_id'])
            ->where('user_id', $validated['user_id'])
            ->exists();

        if ($exists) {
            return back()
                ->withInput()
                ->withErrors(['user_id' => 'This User ID already exists in the selected division.']);
        }

        DivisionUser::create($validated);

        return redirect()
            ->route('divisions.show', $validated['division_id'])
            ->with('success', 'User added successfully.');
    }

    public function edit(DivisionUser $divisionUser)
    {
        $divisionUser->load('division');
        $divisions = Division::orderBy('name')->get();

        return view('users.edit', compact('divisionUser', 'divisions'));
    }

    public function update(Request $request, DivisionUser $divisionUser)
    {
        $validated = $request->validate([
            'division_id' => ['required', 'exists:divisions,id'],
            'name' => ['required', 'string', 'max:255'],
            'user_id' => [
                'required',
                'string',
                'max:255',
                Rule::unique('division_users', 'user_id')
                    ->where('division_id', $request->input('division_id'))
                    ->ignore($divisionUser->id),
            ],
            'remarks' => ['nullable', 'string', 'max:1000'],
        ]);

        $divisionUser->update($validated);

        return redirect()
            ->route('divisions.show', $validated['division_id'])
            ->with('success', 'User updated successfully.');
    }

    public function destroy(DivisionUser $divisionUser)
    {
        $divisionId = $divisionUser->division_id;
        $divisionUser->delete();

        return redirect()
            ->route('divisions.show', $divisionId)
            ->with('success', 'User deleted successfully.');
    }
}
