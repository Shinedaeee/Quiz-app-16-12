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
<h1 class="text-2xl font-bold mb-4">Panel administratora</h1>

<div class="space-y-3">
    <a href="{{ route('admin.quizzes.index') }}"
       class="block bg-white shadow p-4 rounded hover:bg-gray-50">
        Zarządzaj quizami
    </a>

    <a href="{{ route('admin.questions.index') }}"
       class="block bg-white shadow p-4 rounded hover:bg-gray-50">
        Zarządzaj pytaniami
    </a>

    <form method="POST" action="{{ route('admin.logout') }}">
        @csrf
        <button class="mt-4 text-red-600">
            Wyloguj
        </button>
    </form>
</div>
@endsection

</body>
</html>