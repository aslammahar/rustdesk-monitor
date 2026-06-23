<?php

namespace App\Http\Controllers;

use App\Models\Device;
use App\Models\Team;
use App\Services\LiveKitTokenService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Stale devices offline mark karo
        Device::where('is_active', true)
            ->where('is_online', true)
            ->where('last_seen_at', '<', now()->subSeconds(30))
            ->update(['is_online' => false]);

        if ($user->isOwner()) {
            $teams = Team::with(['devices' => function ($q) {
                $q->where('is_active', true)->orderBy('device_name');
            }])->where('is_active', true)->orderBy('name')->get();
        } else {
            $teamIds = $user->teamIds();
            $teams = Team::with(['devices' => function ($q) {
                $q->where('is_active', true)->orderBy('device_name');
            }])->whereIn('id', $teamIds)
              ->where('is_active', true)
              ->orderBy('name')
              ->get();
        }

        $totalDevices  = $teams->sum(fn($t) => $t->devices->count());
        $onlineDevices = $teams->sum(fn($t) => $t->devices->where('is_online', true)->count());

        return view('dashboard.index', compact('teams', 'totalDevices', 'onlineDevices', 'user'));
    }

    public function feed()
    {
        $user = Auth::user();

        Device::where('is_active', true)
            ->where('is_online', true)
            ->where('last_seen_at', '<', now()->subSeconds(30))
            ->update(['is_online' => false]);

        if ($user->isOwner()) {
            $devices = Device::with('team')->where('is_active', true)->get();
        } else {
            $teamIds = $user->teamIds();
            $devices = Device::with('team')
                ->whereIn('team_id', $teamIds)
                ->where('is_active', true)
                ->get();
        }

        return response()->json($devices->map(fn($d) => [
            'id'             => $d->id,
            'is_online'      => $d->is_online,
            'screenshot_url' => $d->screenshotUrl(),
            'last_seen'      => $d->lastSeenHuman(),
        ]));
    }

    public function livekitToken(Device $device, LiveKitTokenService $liveKit)
    {
        $user = Auth::user();

        if (!$device->is_active || !$this->userCanViewDevice($user, $device)) {
            abort(403);
        }

        if (!$liveKit->isConfigured()) {
            return response()->json(['error' => 'LiveKit is not configured.'], 503);
        }

        return response()->json([
            'url' => config('livekit.url'),
            'room' => $liveKit->roomName($device),
            'token' => $liveKit->viewerToken($device, $user),
        ]);
    }

    private function userCanViewDevice($user, Device $device): bool
    {
        if ($user->isOwner()) {
            return true;
        }

        return in_array($device->team_id, $user->teamIds(), true);
    }
}
