<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Team;
use Illuminate\Http\Request;

class GameController extends Controller
{
    // PUT /api/matches/{id}/result
    public function updateResult(Request $request, $id)
    {
        $request->validate([
            'home_goals' => 'required|integer|min:0',
            'away_goals' => 'required|integer|min:0',
        ]);

        $game = Game::findOrFail($id);
        $game->home_goals = $request->home_goals;
        $game->away_goals = $request->away_goals;
        $game->played = true;
        $game->save();

        // Actualizamos estadísticas
        $home = Team::find($game->home_team_id);
        $away = Team::find($game->away_team_id);

        $home->played += 1;
        $away->played += 1;

        $home->goals_for += $request->home_goals;
        $home->goals_against += $request->away_goals;

        $away->goals_for += $request->away_goals;
        $away->goals_against += $request->home_goals;

        $home->goal_diff = $home->goals_for - $home->goals_against;
        $away->goal_diff = $away->goals_for - $away->goals_against;

        // Asignamos puntos
        if ($request->home_goals > $request->away_goals) {
            $home->points += 3;
        } elseif ($request->home_goals < $request->away_goals) {
            $away->points += 3;
        } else {
            $home->points += 1;
            $away->points += 1;
        }

        $home->save();
        $away->save();

        return response()->json([
            'message' => 'Resultado actualizado correctamente',
            'match' => $game
        ]);
    }

    // GET /api/standings
    public function standings()
    {
        $teams = Team::all();

        $standings = [];

        foreach ($teams as $team) {
            $standings[] = [
                'team' => $team->name,
                'played' => $team->played,
                'wins' => $this->calculateWins($team->id),
                'draws' => $this->calculateDraws($team->id),
                'losses' => $this->calculateLosses($team->id),
                'goals_for' => $team->goals_for,
                'goals_against' => $team->goals_against,
                'goal_difference' => $team->goal_diff,
                'points' => $team->points,
            ];
        }

        // Ordenar la tabla por puntos y diferencia de goles
        usort($standings, function ($a, $b) {
            if ($a['points'] === $b['points']) {
                return $b['goal_difference'] <=> $a['goal_difference'];
            }
            return $b['points'] <=> $a['points'];
        });

        return response()->json($standings);
    }

    private function calculateWins($teamId)
    {
        return Game::where(function ($q) use ($teamId) {
            $q->where('home_team_id', $teamId)
                ->whereColumn('home_goals', '>', 'away_goals');
        })->orWhere(function ($q) use ($teamId) {
            $q->where('away_team_id', $teamId)
                ->whereColumn('away_goals', '>', 'home_goals');
        })->count();
    }

    private function calculateDraws($teamId)
    {
        return Game::where(function ($q) use ($teamId) {
            $q->where('home_team_id', $teamId)
                ->orWhere('away_team_id', $teamId);
        })->whereColumn('home_goals', '=', 'away_goals')->count();
    }

    private function calculateLosses($teamId)
    {
        return Game::where(function ($q) use ($teamId) {
            $q->where('home_team_id', $teamId)
                ->whereColumn('home_goals', '<', 'away_goals');
        })->orWhere(function ($q) use ($teamId) {
            $q->where('away_team_id', $teamId)
                ->whereColumn('away_goals', '<', 'home_goals');
        })->count();
    }
    public function index()
    {
        $games = Game::with(['homeTeam', 'awayTeam'])->get();

        // Formateamos los datos para que el frontend reciba nombres en lugar de IDs
        $data = $games->map(function ($game) {
            return [
                'id' => $game->id,
                'home_team' => $game->homeTeam->name ?? '—',
                'away_team' => $game->awayTeam->name ?? '—',
                'home_goals' => $game->home_goals,
                'away_goals' => $game->away_goals,
                'played' => $game->played,
            ];
        });

        return response()->json($data);
    }
}
