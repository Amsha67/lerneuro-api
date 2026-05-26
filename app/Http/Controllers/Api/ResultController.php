<?php

namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\Result;
use App\Models\TestSession;
use Illuminate\Http\Request;

class ResultController extends Controller
{
    // Enregistrer un résultat
    public function store(Request $request)
    {
        $request->validate([
            'test_session_id' => 'required|exists:test_sessions,id',
            'test_id'         => 'required|exists:tests,id',
            'score'           => 'required|integer',
            'score_max'       => 'required|integer',
            'niveau'          => 'required|string',
            'message'         => 'nullable|string',
            'specialiste'     => 'nullable|string',
        ]);

        $result = Result::create([
            'test_session_id' => $request->test_session_id,
            'user_id'         => $request->user()->id,
            'test_id'         => $request->test_id,
            'score'           => $request->score,
            'score_max'       => $request->score_max,
            'niveau'          => $request->niveau,
            'message'         => $request->message,
            'specialiste'     => $request->specialiste,
            'passed_at'       => now(),
        ]);

        return response()->json($result, 201);
    }

    // Tous les résultats de l'utilisateur connecté
    public function index(Request $request)
    {
        $results = Result::with('test')
            ->where('user_id', $request->user()->id)
            ->orderBy('passed_at', 'desc')
            ->get();

        return response()->json($results);
    }

    // Données pour le graphique d'évolution
    public function evolution(Request $request)
    {
        $results = Result::with('test')
            ->where('user_id', $request->user()->id)
            ->orderBy('passed_at', 'asc')
            ->get()
            ->map(function ($r) {
                return [
                    'date'      => $r->passed_at,
                    'test_name' => $r->test->title,
                    'score'     => $r->score,
                    'score_max' => $r->score_max,
                    'niveau'    => $r->niveau,
                ];
            });

        return response()->json($results);
    }
}