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

<h1 class="text-2xl font-bold mb-6">{{ $quiz->title }}</h1>

<form method="POST" action="{{ route('quizzes.submit', $quiz) }}">
@csrf

@foreach($quiz->questions as $question)
    <div class="bg-white shadow p-4 rounded mb-5">

        <p class="font-semibold mb-2">
            {{ $loop->iteration }}. {{ $question->text }}
        </p>

        <input type="text"
               name="answers[{{ $question->id }}]"
               class="border p-2 w-full"
               value="{{ old("answers.$question->id") }}"
               placeholder="Wpisz odpowiedź">

        @error("answers.$question->id")
            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>
@endforeach

<button class="bg-blue-600 text-white px-6 py-2 rounded">
    Zatwierdź odpowiedzi
</button>

</form>

@endsection

</body>
</html>