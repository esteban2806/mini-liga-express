<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Game;

class GamesTableSeeder extends Seeder
{
    public function run(): void
    {
        $games = [
            ['home_team_id' => 1, 'away_team_id' => 2, 'home_score' => 0, 'away_score' => 0],
            ['home_team_id' => 3, 'away_team_id' => 4, 'home_score' => 0, 'away_score' => 0],
            ['home_team_id' => 1, 'away_team_id' => 3, 'home_score' => 0, 'away_score' => 0],
        ];

        foreach ($games as $game) {
            Game::create($game);
        }
    }
}
