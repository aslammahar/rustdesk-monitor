<?php

namespace App\Http\Controllers;

use App\Models\Device;
use App\Services\LiveKitTokenService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AgentController extends Controller
{
    public function ping(Request $request)
    {
        $token = $request->header('X-Agent-Token') ?? $request->input('token');

        if (!$token) {
            return response()->json(['error' => 'No token provided'], 401);
        }

        $device = Device::where('agent_token', $token)
            ->where('is_active', true)
            ->first();

        if (!$device) {
            return response()->json(['error' => 'Invalid token'], 401);
        }

        $device->is_online    = true;
        $device->last_seen_at = now();
        $device->ip_address   = $request->ip();

        if ($request->filled('os_info')) {
            $device->os_info = $request->input('os_info');
        }

        // File upload screenshot
        if ($request->hasFile('screenshot')) {
            $file = $request->file('screenshot');

            if ($device->screenshot_path) {
                Storage::disk('public')->delete($device->screenshot_path);
            }

            $path = $file->storeAs(
                'screenshots',
                'device_' . $device->id . '.jpg',
                'public'
            );
            $device->screenshot_path = $path;
        }

        // Base64 screenshot
        if ($request->filled('screenshot_base64')) {
            $imageData = $request->input('screenshot_base64');

            if (str_contains($imageData, ',')) {
                $imageData = explode(',', $imageData)[1];
            }

            $decoded = base64_decode($imageData);
            if ($decoded) {
                $filename = 'screenshots/device_' . $device->id . '.jpg';
                Storage::disk('public')->put($filename, $decoded);
                $device->screenshot_path = $filename;
            }
        }

        $device->save();

        return response()->json(['status' => 'ok', 'device_id' => $device->id]);
    }

    public function livekitToken(Request $request, LiveKitTokenService $liveKit)
    {
        $token = $request->header('X-Agent-Token') ?? $request->input('token');

        if (!$token) {
            return response()->json(['error' => 'No token provided'], 401);
        }

        $device = Device::where('agent_token', $token)
            ->where('is_active', true)
            ->first();

        if (!$device) {
            return response()->json(['error' => 'Invalid token'], 401);
        }

        if (!$liveKit->isConfigured()) {
            return response()->json(['error' => 'LiveKit is not configured'], 503);
        }

        $device->is_online = true;
        $device->last_seen_at = now();
        $device->ip_address = $request->ip();
        $device->save();

        return response()->json([
            'url' => config('livekit.url'),
            'room' => $liveKit->roomName($device),
            'token' => $liveKit->publisherToken($device),
        ]);
    }
}
