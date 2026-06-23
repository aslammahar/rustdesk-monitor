<?php

namespace App\Http\Controllers;

use App\Models\Team;
use Illuminate\Http\Request;

class TeamController extends Controller
{
    public function index()
    {
        $teams = Team::withCount('devices')->orderBy('name')->get();
        return view('teams.index', compact('teams'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'  => 'required|string|max:100|unique:teams,name',
            'color' => 'required|string|max:7',
        ]);

        Team::create($validated);
        return back()->with('success', 'Team "' . $validated['name'] . '" created.');
    }

    public function update(Request $request, Team $team)
    {
        $validated = $request->validate([
            'name'      => 'required|string|max:100|unique:teams,name,' . $team->id,
            'color'     => 'required|string|max:7',
            'is_active' => 'boolean',
        ]);

        $team->update($validated);
        return back()->with('success', 'Team updated.');
    }

    public function destroy(Team $team)
    {
        if ($team->devices()->count() > 0) {
            return back()->with('error', 'Cannot delete team with devices. Remove devices first.');
        }
        $team->delete();
        return back()->with('success', 'Team deleted.');
    }
}