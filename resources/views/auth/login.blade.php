<x-layout title="Pieteikšanās" :center="true">
    <div class="panel">
        <form method="POST" action="{{ route('login') }}">
            @csrf

            <label>E-pasts</label>
            <input type="email" name="email" value="{{ old('email') }}" required>

            <label>Parole</label>
            <input type="password" name="password" required>

            @error('email')
                <p class="error">{{ $message }}</p>
            @enderror

            <button type="submit" class="btn">Pieteikties</button>
        </form>
    </div>
</x-layout>