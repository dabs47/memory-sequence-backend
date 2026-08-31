<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ScoreController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'score' => 'required|integer',
        ]);

        $request->user()->scores()->create([
            'score' => $request->score,
        ]);

        return response()->json(['message' => 'Score saved'], 201);
    }

    public function leaderboard()
    {
        $topScores = \App\Models\Score::with('user')
            ->orderByDesc('score')
            ->limit(10)
            ->get()
            ->map(fn ($score) => [
                'username' => $score->user->username,
                'score' => $score->score,
            ]);

        return response()->json($topScores);
    }
}