<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Team extends Model
{
    protected $fillable = ['name', 'color', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    public function devices()
    {
        return $this->hasMany(Device::class);
    }

    public function managers()
    {
        return $this->belongsToMany(User::class, 'manager_team');
    }

    public function onlineDevicesCount(): int
    {
        return $this->devices()
            ->where('is_active', true)
            ->where('is_online', true)
            ->count();
    }

    public function totalDevicesCount(): int
    {
        return $this->devices()
            ->where('is_active', true)
            ->count();
    }
}