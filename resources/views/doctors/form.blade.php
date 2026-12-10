<form method="POST" action="{{ $action }}">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <div class="form-group">
        <label class="form-label" for="name">Nama Dokter</label>
        <input class="form-control" id="name" name="name" type="text"
            value="{{ old('name', $doctor->name ?? '') }}" maxlength="100" required autofocus>
        <p class="form-hint">Maksimal 100 karakter.</p>
        @error('name')
            <p class="form-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="form-group">
        <label class="form-label" for="specialization">Spesialisasi</label>
        <input class="form-control" id="specialization" name="specialization" type="text"
            value="{{ old('specialization', $doctor->specialization ?? '') }}" maxlength="100" required>
        <p class="form-hint">Contoh: Anak, Jantung, atau Penyakit Dalam.</p>
        @error('specialization')
            <p class="form-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="form-actions">
        <button class="button button-primary" type="submit">{{ $buttonText }}</button>
        <a class="button button-muted" href="{{ route('doctors.index') }}">Kembali</a>
    </div>
</form>
