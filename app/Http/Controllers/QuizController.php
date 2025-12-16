<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use Illuminate\Http\Request;

class QuizController extends Controller
{
    public function home()
    {
        $quizzes = Quiz::all();
        return view('home', compact('quizzes'));
    }

    public function index()
    {
        $quizzes = Quiz::all();
        return view('quizzes.index', compact('quizzes'));
    }

    public function show(Quiz $quiz)
    {
        $quiz->load('questions');
        return view('quizzes.show', compact('quiz'));
    }

    public function submit(Request $request, Quiz $quiz)
    {
        $rules = [];
        foreach ($quiz->questions as $question) {
            $rules["answers.{$question->id}"] = 'required|string|min:1|max:25';
        }

        $messages = [
            'required' => 'To pytanie wymaga odpowiedzi.',
            'min'      => 'Odpowiedź musi mieć co najmniej 1 znak.',
            'max'      => 'Odpowiedź może mieć maksymalnie 25 znaków.',
        ];

        $validated = $request->validate($rules, $messages);

        $score = 0;

        foreach ($quiz->questions as $q) {
            $userAnswer = strtolower(trim($validated['answers'][$q->id]));
            $correct    = strtolower(trim($q->correct_answer));

            if ($userAnswer === $correct) {
                $score++;
            }
        }

        return redirect()->route('results.show', [
            'quiz'  => $quiz->id,
            'score' => $score
        ]);
    }
}
