<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Team;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ─── Create Owner account ─────────────────────────────────────────────
        User::create([
            'name'     => 'Owner',
            'email'    => 'owner@company.com',    // CHANGE THIS
            'password' => Hash::make('password123'), // CHANGE THIS
            'role'     => 'owner',
            'is_active'=> true,
        ]);

        // ─── Create sample teams ──────────────────────────────────────────────
        $teams = [
            ['name' => 'QA',      'color' => '#6366f1'],
            ['name' => 'Closer',  'color' => '#22c55e'],
            ['name' => 'Avatar',  'color' => '#f59e0b'],
            ['name' => 'Support', 'color' => '#ef4444'],
            ['name' => 'Sales',   'color' => '#06b6d4'],
        ];

        foreach ($teams as $team) {
            Team::create($team);
        }

        echo "\n✅ Owner created: owner@company.com / password123\n";
        echo "✅ Sample teams created: QA, Closer, Avatar, Support, Sales\n";
        echo "⚠️  Change owner email and password after first login!\n\n";
    }
}
