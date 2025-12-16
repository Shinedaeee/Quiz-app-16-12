@extends('layouts.app')

@section('content')
<h1 class="text-xl font-bold mb-4">Edytuj quiz</h1>

<form method="POST" action="{{ route('admin.quizzes.update', $quiz) }}" class="max-w-md">
    @csrf
    @method('PUT')

    <label class="block mb-2">
        Tytuł:
        <input name="title" value="{{ old('title', $quiz->title) }}" class="border p-2 w-full mt-1">
    </label>

    <label class="block mb-4">
        Kategoria:
        <input name="category" value="{{ old('category', $quiz->category) }}" class="border p-2 w-full mt-1">
    </label>

    <button class="bg-blue-600 text-white px-4 py-2 rounded">
        Zapisz zmiany
    </button>
</form>
@endsection
