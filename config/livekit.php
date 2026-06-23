<?php

return [
    'url' => env('LIVEKIT_URL'),
    'api_key' => env('LIVEKIT_API_KEY'),
    'api_secret' => env('LIVEKIT_API_SECRET'),
    'room_prefix' => env('LIVEKIT_ROOM_PREFIX', 'rd-device-'),
    'token_ttl' => (int) env('LIVEKIT_TOKEN_TTL', 3600),
];
