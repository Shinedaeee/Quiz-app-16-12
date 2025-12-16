@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-4">Quizy</h1>

<a href="{{ route('admin.quizzes.create') }}"
   class="bg-green-600 text-white px-4 py-2 rounded">
   ➕ Dodaj quiz
</a>

@if(session('success'))
    <p class="mt-2 text-green-600">{{ session('success') }}</p>
@endif

<table class="w-full mt-4 bg-white shadow rounded">
    <tr class="border-b bg-gray-100">
        <th class="p-2 text-left">Tytuł</th>
        <th class="p-2 text-left">Kategoria</th>
        <th class="p-2">Akcje</th>
    </tr>

    @foreach($quizzes as $quiz)
    <tr class="border-b">
        <td class="p-2">{{ $quiz->title }}</td>
        <td class="p-2">{{ $quiz->category }}</td>
        <td class="p-2 text-center space-x-2">
            <a href="{{ route('admin.quizzes.edit', $quiz) }}" class="text-blue-600">Edytuj</a>

            <form method="POST" action="{{ route('admin.quizzes.destroy', $quiz) }}" class="inline">
                @csrf
                @method('DELETE')
                <button class="text-red-600" onclick="return confirm('Usunąć quiz?')">
                    Usuń
                </button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
@endsection
