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
<h1 class="text-2xl font-bold mb-4">Pytania</h1>

<a href="{{ route('admin.questions.create') }}"
   class="bg-green-600 text-white px-4 py-2 rounded">
   ➕ Dodaj pytanie
</a>

@if(session('success'))
    <p class="mt-2 text-green-600">{{ session('success') }}</p>
@endif

<table class="w-full mt-4 bg-white shadow rounded">
    <tr class="border-b bg-gray-100">
        <th class="p-2 text-left">Pytanie</th>
        <th class="p-2 text-left">Quiz</th>
        <th class="p-2 text-left">Poprawna odpowiedź</th>
        <th class="p-2">Akcje</th>
    </tr>

    @foreach($questions as $question)
    <tr class="border-b">
        <td class="p-2">{{ $question->text }}</td>
        <td class="p-2">{{ $question->quiz->title ?? '-' }}</td>
        <td class="p-2">{{ $question->correct_answer }}</td>
        <td class="p-2 text-center space-x-2">
            <a href="{{ route('admin.questions.edit', $question) }}" class="text-blue-600">Edytuj</a>

            <form method="POST" action="{{ route('admin.questions.destroy', $question) }}" class="inline">
                @csrf
                @method('DELETE')
                <button class="text-red-600" onclick="return confirm('Usunąć pytanie?')">
                    Usuń
                </button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
@endsection

</body>
</html>