<?php

namespace App\Http\Controllers;

use App\Models\Device;
use App\Models\Team;
use Illuminate\Http\Request;

class DeviceController extends Controller
{
    public function index()
    {
        $devices = Device::with('team')
            ->orderBy('team_id')
            ->orderBy('device_name')
            ->paginate(50);
        $teams = Team::where('is_active', true)->orderBy('name')->get();
        return view('devices.index', compact('devices', 'teams'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'team_id'     => 'required|exists:teams,id',
            'device_name' => 'required|string|max:100',
            'rustdesk_id' => 'required|string|max:50',
        ]);

        $device = Device::create([
            'team_id'     => $validated['team_id'],
            'device_name' => $validated['device_name'],
            'rustdesk_id' => $validated['rustdesk_id'],
            'agent_token' => Device::generateToken(),
        ]);

        return back()->with('success', 'Device "' . $device->device_name . '" added. Token: ' . $device->agent_token);
    }

    public function update(Request $request, Device $device)
    {
        $validated = $request->validate([
            'team_id'     => 'required|exists:teams,id',
            'device_name' => 'required|string|max:100',
            'rustdesk_id' => 'required|string|max:50',
            'is_active'   => 'boolean',
        ]);

        $device->update($validated);
        return back()->with('success', 'Device updated.');
    }

    public function destroy(Device $device)
    {
        if ($device->screenshot_path) {
            \Storage::disk('public')->delete($device->screenshot_path);
        }
        $device->delete();
        return back()->with('success', 'Device deleted.');
    }

    public function regenerateToken(Device $device)
    {
        $device->update(['agent_token' => Device::generateToken()]);
        return back()->with('success', 'Token regenerated: ' . $device->agent_token);
    }

    public function showToken(Device $device)
    {
        return response()->json([
            'token'  => $device->agent_token,
            'device' => $device->device_name,
        ]);
    }
}