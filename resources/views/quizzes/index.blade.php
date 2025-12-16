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

</body>
</html>