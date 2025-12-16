<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Quiz;
use Illuminate\Http\Request;

class AdminQuizController extends Controller
{
    public function index()
    {
        $quizzes = Quiz::all();
        return view('admin.quizzes.index', compact('quizzes'));
    }

    public function create()
    {
        return view('admin.quizzes.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|min:3|max:100',
            'category' => 'required|min:3|max:100',
        ], [
            'title.required' => 'Tytuł jest wymagany.',
            'category.required' => 'Kategoria jest wymagana.',
        ]);

        Quiz::create($validated);

        return redirect()->route('admin.quizzes.index')
            ->with('success', 'Quiz został dodany.');
    }

    public function edit(Quiz $quiz)
    {
        return view('admin.quizzes.edit', compact('quiz'));
    }

    public function update(Request $request, Quiz $quiz)
    {
        $validated = $request->validate([
            'title' => 'required|min:3|max:100',
            'category' => 'required|min:3|max:100',
        ]);

        $quiz->update($validated);

        return redirect()->route('admin.quizzes.index')
            ->with('success', 'Quiz został zaktualizowany.');
    }

    public function destroy(Quiz $quiz)
    {
        // usuwamy najpierw pytania, potem quiz
        $quiz->questions()->delete();
        $quiz->delete();

        return redirect()->route('admin.quizzes.index')
            ->with('success', 'Quiz oraz jego pytania zostały usunięte.');
    }
}
