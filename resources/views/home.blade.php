<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    @extends('layouts.app')

@section('content')

{{-- PRZYCISK PANEL ADMINISTRATORA --}}
<div class="mb-6">
    <a href="{{ route('admin.dashboard') }}"
       class="inline-block bg-gray-800 text-white px-4 py-2 rounded hover:bg-gray-700">
        Panel administratora
    </a>
</div>

<h1 class="text-2xl font-bold mb-4">Wybierz quiz</h1>

{{-- LISTA QUIZÓW --}}
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
    @foreach($quizzes as $quiz)
        <div class="bg-white shadow p-4 rounded">
            <h2 class="font-semibold mb-2">{{ $quiz->title }}</h2>
            <p class="text-gray-600 mb-3">Kategoria: {{ $quiz->category }}</p>

            <a href="{{ route('quizzes.show', $quiz) }}"
               class="bg-blue-600 text-white px-4 py-2 rounded block text-center hover:bg-blue-700">
               Rozpocznij
            </a>
        </div>
    @endforeach
</div>

@endsection
</body>
</html>