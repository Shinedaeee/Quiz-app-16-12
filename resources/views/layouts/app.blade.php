<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Quiz App</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-800">

<nav class="bg-white shadow mb-6 p-4">
    <a href="{{ route('home') }}" class="font-bold text-xl">Quiz App</a>
</nav>

<div class="container mx-auto px-4">
    @yield('content')
</div>

</body>
</html>

</body>
</html>