<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Device extends Model
{
    protected $fillable = [
        'team_id',
        'rustdesk_id',
        'device_name',
        'agent_token',
        'screenshot_path',
        'ip_address',
        'os_info',
        'is_online',
        'last_seen_at',
        'is_active',
    ];

    protected $casts = [
        'is_online'    => 'boolean',
        'is_active'    => 'boolean',
        'last_seen_at' => 'datetime',
    ];

    public function team()
    {
        return $this->belongsTo(Team::class);
    }

    public static function generateToken(): string
    {
        return Str::random(48);
    }

    public function screenshotUrl(): ?string
    {
        if (!$this->screenshot_path) return null;
        return asset('storage/' . $this->screenshot_path);
    }

    public function isStale(): bool
    {
        if (!$this->last_seen_at) return true;
        return $this->last_seen_at->diffInSeconds(now()) > 30;
    }

    public function rustdeskUrl(): string
    {
        return 'rustdesk://connect/' . $this->rustdesk_id;
    }

    public function lastSeenHuman(): string
    {
        if (!$this->last_seen_at) return 'Never';
        return $this->last_seen_at->diffForHumans();
    }
}