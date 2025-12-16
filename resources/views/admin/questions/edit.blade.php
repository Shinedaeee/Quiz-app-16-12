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
<h1 class="text-xl font-bold mb-4">Edytuj pytanie</h1>

<form method="POST" action="{{ route('admin.questions.update', $question) }}" class="max-w-md">
    @csrf
    @method('PUT')

    <label class="block mb-2">
        Quiz:
        <select name="quiz_id" class="border p-2 w-full mt-1">
            @foreach($quizzes as $quiz)
                <option value="{{ $quiz->id }}" {{ $question->quiz_id == $quiz->id ? 'selected' : '' }}>
                    {{ $quiz->title }}
                </option>
            @endforeach
        </select>
    </label>

    <label class="block mb-2">
        Treść pytania:
        <input name="text" value="{{ old('text', $question->text) }}" class="border p-2 w-full mt-1">
    </label>

    <label class="block mb-2">
        Poprawna odpowiedź:
        <input name="correct_answer" value="{{ old('correct_answer', $question->correct_answer) }}" class="border p-2 w-full mt-1">
    </label>

    <button class="bg-blue-600 text-white px-4 py-2 rounded mt-2">
        Zapisz zmiany
    </button>
</form>
@endsection

</body>
</html>