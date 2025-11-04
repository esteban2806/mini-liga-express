<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Team;

class TeamsTableSeeder extends Seeder
{
    public function run(): void
    {
        $teams = [
            ['name' => 'Tigres FC'],
            ['name' => 'Leones United'],
            ['name' => 'Halcones Club'],
            ['name' => 'Panteras FC'],
        ];

        foreach ($teams as $team) {
            Team::create($team);
        }
    }
}
