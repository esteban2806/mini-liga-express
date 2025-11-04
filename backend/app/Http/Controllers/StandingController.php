<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Team;
use App\Models\Game;

class StandingController extends Controller
{
    public function index()
    {
        $equipos = Team::all();
        $tabla = [];

        foreach ($equipos as $equipo) {
            $partidosLocal = Game::where('home_team_id', $equipo->id)->get();
            $partidosVisitante = Game::where('away_team_id', $equipo->id)->get();

            $pj = $partidosLocal->count() + $partidosVisitante->count();
            $pg = 0;
            $pe = 0;
            $pp = 0;
            $gf = 0;
            $gc = 0;

            foreach ($partidosLocal as $p) {
                $gf += $p->home_goals;
                $gc += $p->away_goals;
                if ($p->home_goals > $p->away_goals) $pg++;
                elseif ($p->home_goals == $p->away_goals) $pe++;
                else $pp++;
            }

            foreach ($partidosVisitante as $p) {
                $gf += $p->away_goals;
                $gc += $p->home_goals;
                if ($p->away_goals > $p->home_goals) $pg++;
                elseif ($p->away_goals == $p->home_goals) $pe++;
                else $pp++;
            }


            $puntos = $pg * 3 + $pe;
            $gd = $gf - $gc;

            $tabla[] = [
                'equipo' => $equipo->name,
                'pj' => $pj,
                'pg' => $pg,
                'pe' => $pe,
                'pp' => $pp,
                'gf' => $gf,
                'gc' => $gc,
                'gd' => $gd,
                'puntos' => $puntos,
            ];
        }

        usort($tabla, function ($a, $b) {
            if ($a['puntos'] === $b['puntos']) {
                if ($a['gd'] === $b['gd']) {
                    return $b['gf'] <=> $a['gf'];
                }
                return $b['gd'] <=> $a['gd'];
            }
            return $b['puntos'] <=> $a['puntos'];
        });

        return response()->json($tabla);
    }
}
