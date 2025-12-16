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
<h1 class="text-2xl font-bold mb-4">Logowanie administratora</h1>

<form method="POST" action="{{ route('admin.login') }}" class="max-w-sm">
    @csrf

    <label class="block mb-2">
        Hasło administratora:
        <input type="password" name="password" class="border p-2 w-full mt-1">
    </label>

    @error('password')
        <p class="text-red-600 text-sm mb-2">{{ $message }}</p>
    @enderror

    <button class="bg-blue-600 text-white px-4 py-2 rounded">
        Zaloguj
    </button>
</form>

<a href="{{ route('home') }}" class="inline-block mt-4 text-blue-600">
    ← Powrót na stronę główną
</a>
@endsection

</body>
</html>