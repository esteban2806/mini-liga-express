<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Team;

class TeamController extends Controller
{
    // GET /api/teams
    public function index()
    {
        return response()->json(Team::all());
    }

    // POST /api/teams
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
        ]);

        $team = Team::create([
            'name' => $request->name,
        ]);

        return response()->json($team, 201);
    }
    public function destroy($id)
    {
        $team = Team::find($id);

        if (!$team) {
            return response()->json(['message' => 'Equipo no encontrado'], 404);
        }

        $team->delete();

        return response()->json(['message' => 'Equipo eliminado correctamente']);
    }
}
