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
<h1 class="text-xl font-bold mb-4">Dodaj pytanie</h1>

<form method="POST" action="{{ route('admin.questions.store') }}" class="max-w-md">
    @csrf

    <label class="block mb-2">
        Quiz:
        <select name="quiz_id" class="border p-2 w-full mt-1">
            <option value="">-- wybierz quiz --</option>
            @foreach($quizzes as $quiz)
                <option value="{{ $quiz->id }}" {{ old('quiz_id') == $quiz->id ? 'selected' : '' }}>
                    {{ $quiz->title }}
                </option>
            @endforeach
        </select>
    </label>
    @error('quiz_id')
        <p class="text-red-600 text-sm mb-2">{{ $message }}</p>
    @enderror

    <label class="block mb-2">
        Treść pytania:
        <input name="text" value="{{ old('text') }}" class="border p-2 w-full mt-1">
    </label>
    @error('text')
        <p class="text-red-600 text-sm mb-2">{{ $message }}</p>
    @enderror

    <label class="block mb-2">
        Poprawna odpowiedź:
        <input name="correct_answer" value="{{ old('correct_answer') }}" class="border p-2 w-full mt-1">
    </label>
    @error('correct_answer')
        <p class="text-red-600 text-sm mb-2">{{ $message }}</p>
    @enderror

    <button class="bg-blue-600 text-white px-4 py-2 rounded mt-2">
        Zapisz
    </button>
</form>
@endsection

</body>
</html>