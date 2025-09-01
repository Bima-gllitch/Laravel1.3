@csrf

<div class="mb-3">
    <label for="judul" class="form-label">Judul</label>
    <input type="text" name="judul" id="judul" class="form-control"
        value="{{ old('judul', $film->judul ?? '') }}" required>
</div>

<div class="mb-3">
    <label for="ringkasan" class="form-label">Ringkasan</label>
    <input type="text" name="ringkasan" id="ringkasan" class="form-control"
        value="{{ old('ringkasan', $film->ringkasan ?? '') }}" required>
</div>

<div class="mb-3">
    <label for="tahun" class="form-label">Tahun</label>
    <input type="number" name="tahun" id="tahun" class="form-control"
        value="{{ old('tahun', $film->tahun ?? '') }}" required>
</div>

<div class="mb-3">
    <label for="genre_id" class="form-label">Genre</label>
    <select name="genre_id" id="genre_id" class="form-control" required>
        <option value="">-- Pilih Genre --</option>
        @foreach($genres as $genre)
            <option value="{{ $genre->id }}"
                {{ old('genre_id', $film->genre_id ?? '') == $genre->id ? 'selected' : '' }}>
                {{ $genre->nama }}
            </option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label for="poster" class="form-label">Poster</label>
    <input type="file" name="poster" id="poster" class="form-control">
    @if (!empty($film->poster))
        <img src="{{ asset('storage/' . $film->poster) }}" alt="" width="100" class="mt-2">
    @endif
</div>

<div class="mb-3">
    <button type="submit" class="btn btn-primary">{{ $submit ?? 'Submit' }}</button>
</div>