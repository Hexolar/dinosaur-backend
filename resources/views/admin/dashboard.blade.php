<x-layout title="Administratora panelis">
    @if (session('status'))
        <p>{{ session('status') }}</p>
    @endif

    <p><a href="{{ route('dinosaurs.create') }}">+ Pievienot dinozauru</a></p>

    @foreach ($dinosaurs as $dinosaur)
        <p>
            <strong>{{ $dinosaur->name }}</strong> ({{ $dinosaur->period }})
            <a href="{{ route('dinosaurs.edit', $dinosaur) }}">Labot</a>
        </p>

        <form method="POST" action="{{ route('dinosaurs.destroy', $dinosaur) }}"
              onsubmit="return confirm('Tiešām dzēst?')">
            @csrf
            @method('DELETE')
            <button type="submit">Dzēst</button>
        </form>
    @endforeach
</x-layout>