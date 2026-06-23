<?php

namespace App\Services;

use App\Models\Device;
use App\Models\User;
use RuntimeException;

class LiveKitTokenService
{
    public function isConfigured(): bool
    {
        return filled(config('livekit.url'))
            && filled(config('livekit.api_key'))
            && filled(config('livekit.api_secret'));
    }

    public function roomName(Device $device): string
    {
        return config('livekit.room_prefix') . $device->id;
    }

    public function viewerToken(Device $device, User $user): string
    {
        return $this->makeToken(
            identity: 'viewer-' . $user->id . '-device-' . $device->id,
            name: $user->name,
            room: $this->roomName($device),
            grants: [
                'roomJoin' => true,
                'room' => $this->roomName($device),
                'canPublish' => false,
                'canPublishData' => false,
                'canSubscribe' => true,
                'hidden' => true,
            ],
            metadata: [
                'role' => $user->role,
                'device_id' => $device->id,
            ]
        );
    }

    public function publisherToken(Device $device): string
    {
        return $this->makeToken(
            identity: 'agent-device-' . $device->id,
            name: $device->device_name,
            room: $this->roomName($device),
            grants: [
                'roomJoin' => true,
                'room' => $this->roomName($device),
                'canPublish' => true,
                'canPublishData' => true,
                'canPublishSources' => ['screen_share'],
                'canSubscribe' => false,
            ],
            metadata: [
                'role' => 'agent',
                'device_id' => $device->id,
            ]
        );
    }

    private function makeToken(
        string $identity,
        string $name,
        string $room,
        array $grants,
        array $metadata = []
    ): string {
        if (!$this->isConfigured()) {
            throw new RuntimeException('LiveKit is not configured.');
        }

        $now = time();
        $payload = [
            'exp' => $now + (int) config('livekit.token_ttl'),
            'iss' => config('livekit.api_key'),
            'sub' => $identity,
            'nbf' => $now - 10,
            'name' => $name,
            'video' => $grants,
            'metadata' => json_encode($metadata),
            'attributes' => [
                'room' => $room,
            ],
        ];

        $segments = [
            $this->base64UrlEncode(json_encode(['alg' => 'HS256', 'typ' => 'JWT'])),
            $this->base64UrlEncode(json_encode($payload)),
        ];

        $signature = hash_hmac('sha256', implode('.', $segments), config('livekit.api_secret'), true);
        $segments[] = $this->base64UrlEncode($signature);

        return implode('.', $segments);
    }

    private function base64UrlEncode(string $value): string
    {
        return rtrim(strtr(base64_encode($value), '+/', '-_'), '=');
    }
}
