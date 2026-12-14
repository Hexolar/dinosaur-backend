@props(['title' => 'Dinozauri'])

<!DOCTYPE html>
<html lang="lv">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    <style>
        body { font-family: sans-serif; max-width: 800px; margin: 30px auto; padding: 0 15px; }
        input, select, textarea { display: block; width: 100%; margin: 5px 0 15px; padding: 8px; box-sizing: border-box; }
        .error { color: red; }
    </style>
</head>
<body>
    @auth
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">Iziet</button>
        </form>
    @endauth

    <h1>{{ $title }}</h1>

    {{ $slot }}
</body>
</html>