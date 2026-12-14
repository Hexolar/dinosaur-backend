<x-layout :title="$dinosaur->exists ? 'Labot dinozauru' : 'Jauns dinozaurs'">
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
        <input type="file" name="image" accept="image/*">

        <button type="submit">Saglabāt</button>
    </form>

    <p><a href="{{ route('dashboard') }}">Atpakaļ</a></p>
</x-layout>