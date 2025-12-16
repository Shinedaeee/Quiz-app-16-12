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

<h1 class="text-2xl font-bold mb-4">Wynik quizu</h1>

<p class="text-lg">
    Twój wynik: <strong>{{ $score }} / {{ $total }}</strong>
</p>

<a href="{{ route('home') }}" class="text-blue-600 mt-4 inline-block">
    Wróć na stronę główną
</a>

@endsection

</body>
</html>