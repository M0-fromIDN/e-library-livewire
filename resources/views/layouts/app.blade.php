<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'E-Library' }}</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">


</head>
<body>
        <div class="navbar">
        <h1>E-Library</h1>
        <div class="nav-links">
            <a href="/books">Home</a>
            <a href="/catalog">About</a>
            <a href="/login">Login</a>
        </div>
    </div>

    {{ $slot }}

    @livewireScripts
</body>
</html>
