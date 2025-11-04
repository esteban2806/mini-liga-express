<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Team;
use App\Models\Game;

class StandingsTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function calcula_correctamente_la_tabla_de_posiciones()
    {
        // Crear dos equipos con nombres que usaremos en el assert
        $teamA = Team::create(['name' => 'Tigres']);
        $teamB = Team::create(['name' => 'Leones']);

        // Crear un partido donde Tigres gana
        Game::create([
            'home_team_id' => $teamA->id,
            'away_team_id' => $teamB->id,
            'home_goals'   => 2,
            'away_goals'   => 0,
            'played'       => true,
        ]);

        // Llamar al endpoint
        $response = $this->getJson('/api/standings');

        // Verificar que devuelva correctamente 3 puntos a Tigres
        $response->assertStatus(200)
                 ->assertJsonFragment([
                     'equipo'  => 'Tigres',
                     'puntos'  => 3
                 ]);
    }
}
