<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Test;
use App\Models\TestSession;
use App\Models\UserAnswer;
use App\Models\Result;
use Illuminate\Http\Request;

class TestController extends Controller
{
    // Liste de tous les tests
    public function index()
    {
        $tests = Test::all();
        return response()->json($tests);
    }

    // Détail d'un test avec ses questions et réponses possibles
    public function show($id)
    {
        $test = Test::with(['questions.answers'])->findOrFail($id);
        return response()->json($test);
    }

    // Soumettre les réponses d'un test
    public function submit(Request $request, $id)
    {
        $request->validate([
    'answers'   => 'nullable|array',
]);

        $test = Test::findOrFail($id);

        // Créer une session de test
        $session = TestSession::create([
            'user_id'      => $request->user()->id,
            'test_id'      => $test->id,
            'started_at'   => now(),
            'completed_at' => now(),
            'status'       => 'completed',
        ]);

        // Enregistrer chaque réponse
        foreach ($request->answers as $answer) {
            UserAnswer::create([
                'test_session_id' => $session->id,
                'question_id'     => $answer['question_id'],
                'answer_value'    => $answer['value'],
                'precision'       => $answer['precision'] ?? null,
            ]);
        }

        return response()->json([
            'message'    => 'Réponses enregistrées.',
            'session_id' => $session->id,
        ], 201);
    }

    // Historique des tests de l'utilisateur connecté
    public function historique(Request $request)
    {
        $sessions = TestSession::with(['test', 'result'])
            ->where('user_id', $request->user()->id)
            ->where('status', 'completed')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($sessions);
    }
}