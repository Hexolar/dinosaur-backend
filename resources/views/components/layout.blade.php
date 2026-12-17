@props(['title' => 'Dinozauri', 'center' => false])

<!DOCTYPE html>
<html lang="lv">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }} · Admin</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>
    @auth
        <nav class="navbar">
            <a class="brand" href="{{ route('dashboard') }}">🦖 Dinozauru admin</a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-outline">Iziet</button>
            </form>
        </nav>
    @endauth

    <main class="container {{ $center ? 'center' : '' }}">
        <h1>{{ $title }}</h1>

        {{ $slot }}
    </main>
</body>
</html>