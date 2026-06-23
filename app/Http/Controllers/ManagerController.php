<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ManagerController extends Controller
{
    public function index()
    {
        $managers = User::where('role', 'manager')
            ->with('teams')
            ->orderBy('name')
            ->get();
        $teams = Team::where('is_active', true)->orderBy('name')->get();
        return view('managers.index', compact('managers', 'teams'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'team_id'  => 'required|exists:teams,id',
        ]);

        $manager = User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role'     => 'manager',
        ]);

        $manager->teams()->attach($validated['team_id']);

        return back()->with('success', 'Manager "' . $manager->name . '" created.');
    }

    public function update(Request $request, User $manager)
    {
        $validated = $request->validate([
            'name'      => 'required|string|max:100',
            'email'     => 'required|email|unique:users,email,' . $manager->id,
            'team_id'   => 'required|exists:teams,id',
            'is_active' => 'boolean',
            'password'  => 'nullable|string|min:6',
        ]);

        $manager->update([
            'name'      => $validated['name'],
            'email'     => $validated['email'],
            'is_active' => $request->boolean('is_active', true),
            ...($validated['password'] ? ['password' => Hash::make($validated['password'])] : []),
        ]);

        $manager->teams()->sync([$validated['team_id']]);

        return back()->with('success', 'Manager updated.');
    }

    public function destroy(User $manager)
    {
        $manager->teams()->detach();
        $manager->delete();
        return back()->with('success', 'Manager deleted.');
    }

    public function toggleActive(User $manager)
    {
        $manager->update(['is_active' => !$manager->is_active]);
        $status = $manager->is_active ? 'activated' : 'deactivated';
        return back()->with('success', 'Manager ' . $status . '.');
    }
}