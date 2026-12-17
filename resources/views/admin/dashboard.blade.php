<x-layout title="Administratora panelis">
    @if (session('status'))
        <p class="alert">{{ session('status') }}</p>
    @endif

    <div class="stats">
        <div class="stat">
            <span>{{ $dinosaurs->count() }}</span> Kopā
        </div>

        @foreach (\App\Models\Dinosaur::PERIODS as $period)
            <div class="stat">
                <span>{{ $dinosaurs->where('period', $period)->count() }}</span> {{ $period }}
            </div>
        @endforeach
    </div>

    <div class="toolbar">
        <h2>Dinozauri</h2>
        <a href="{{ route('dinosaurs.create') }}" class="btn">+ Pievienot dinozauru</a>
    </div>

    <div class="panel">
        <table>
            <thead>
                <tr>
                    <th></th>
                    <th>Nosaukums</th>
                    <th>Periods</th>
                    <th>Barība</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($dinosaurs as $dinosaur)
                    <tr>
                        <td>
                            @if ($dinosaur->image_url)
                                <img class="thumb" src="{{ $dinosaur->image_url }}" alt="{{ $dinosaur->name }}">
                            @else
                                <div class="thumb">🦖</div>
                            @endif
                        </td>
                        <td><strong>{{ $dinosaur->name }}</strong></td>
                        <td><span class="badge" data-period="{{ $dinosaur->period }}">{{ $dinosaur->period }}</span></td>
                        <td>{{ $dinosaur->diet }}</td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('dinosaurs.edit', $dinosaur) }}" class="btn btn-small btn-outline">Labot</a>

                                <form method="POST" action="{{ route('dinosaurs.destroy', $dinosaur) }}"
                                      onsubmit="return confirm('Tiešām dzēst?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-small btn-danger">Dzēst</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="empty-row">Vēl nav neviena dinozaura.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-layout>