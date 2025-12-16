@extends('layouts.app')

@section('content')
<h1 class="text-xl font-bold mb-4">Dodaj quiz</h1>

<form method="POST" action="{{ route('admin.quizzes.store') }}" class="max-w-md">
    @csrf

    <label class="block mb-2">
        Tytuł:
        <input name="title" value="{{ old('title') }}" class="border p-2 w-full mt-1">
    </label>
    @error('title')
        <p class="text-red-600 text-sm mb-2">{{ $message }}</p>
    @enderror

    <label class="block mb-2">
        Kategoria:
        <input name="category" value="{{ old('category') }}" class="border p-2 w-full mt-1">
    </label>
    @error('category')
        <p class="text-red-600 text-sm mb-2">{{ $message }}</p>
    @enderror

    <button class="bg-blue-600 text-white px-4 py-2 rounded mt-2">
        Zapisz
    </button>
</form>
@endsection
