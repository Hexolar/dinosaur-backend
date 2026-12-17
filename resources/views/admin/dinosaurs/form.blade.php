<x-layout :title="$dinosaur->exists ? 'Labot dinozauru' : 'Jauns dinozaurs'">
    <div class="panel form">
        @foreach ($errors->all() as $error)
            <p class="error">{{ $error }}</p>
        @endforeach

        <form method="POST" enctype="multipart/form-data"
              action="{{ $dinosaur->exists ? route('dinosaurs.update', $dinosaur) : route('dinosaurs.store') }}">
            @csrf
            @if ($dinosaur->exists)
                @method('PUT')
            @endif

            <label>Nosaukums</label>
            <input type="text" name="name" value="{{ old('name', $dinosaur->name) }}" required>

            <label>Periods</label>
            <select name="period">
                @foreach (\App\Models\Dinosaur::PERIODS as $period)
                    <option @selected(old('period', $dinosaur->period) === $period)>{{ $period }}</option>
                @endforeach
            </select>

            <label>Barība</label>
            <select name="diet">
                @foreach (\App\Models\Dinosaur::DIETS as $diet)
                    <option @selected(old('diet', $dinosaur->diet) === $diet)>{{ $diet }}</option>
                @endforeach
            </select>

            <label>Apraksts</label>
            <textarea name="description" rows="5" required>{{ old('description', $dinosaur->description) }}</textarea>

            <label>Attēls (līdz 2 MB)</label>
            @if ($dinosaur->image_url)
                <img class="current-image" src="{{ $dinosaur->image_url }}" alt="{{ $dinosaur->name }}">
            @endif
            <input type="file" name="image" accept="image/*">

            <div class="form-buttons">
                <button type="submit" class="btn">Saglabāt</button>
                <a href="{{ route('dashboard') }}" class="btn btn-outline">Atcelt</a>
            </div>
        </form>
    </div>
</x-layout>