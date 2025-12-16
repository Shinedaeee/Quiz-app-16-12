@extends('layouts.app')

@section('content')

<h1 class="text-2xl font-bold mb-4">Lista quizów</h1>

@foreach($quizzes as $quiz)
    <div class="bg-white p-4 shadow rounded mb-3">
        <h2 class="text-xl font-semibold">{{ $quiz->title }}</h2>
        <p class="text-gray-600">{{ $quiz->category }}</p>

        <a href="{{ route('quizzes.show', $quiz) }}"
           class="text-blue-600 mt-2 inline-block">
           Rozpocznij quiz →
        </a>
    </div>
@endforeach

@endsection
