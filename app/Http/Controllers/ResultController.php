<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use Illuminate\Http\Request;

class ResultController extends Controller
{
    public function show(Quiz $quiz, Request $request)
    {
        $score = $request->query('score');
        $total = $quiz->questions()->count();

        return view('quizzes.result', compact('quiz', 'score', 'total'));
    }
}
