@extends('adminlte::page')

@section('title', 'Tambah Peran')

@section('content_header')
    <h1>Tambah Peran untuk Film: {{ $film->judul }}</h1>
@stop

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('peran.store', $film->id) }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="cast_id">Pilih Cast</label>
                <select name="cast_id" id="cast_id" class="form-control @error('cast_id') is-invalid @enderror">
                    <option value="">-- Pilih Cast --</option>
                    @foreach($casts as $cast)
                        <option value="{{ $cast->id }}" {{ old('cast_id') == $cast->id ? 'selected' : '' }}>
                            {{ $cast->nama }}
                        </option>
                    @endforeach
                </select>
                @error('cast_id')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="nama">Peran Dalam Film Sebagai</label>
                <input type="text" name="nama" id="nama" 
                       value="{{ old('nama') }}"
                       minlength="2" 
                       class="form-control @error('nama') is-invalid @enderror" 
                       placeholder="Masukkan minimal 2 huruf">
                @error('nama')
                    <span class="invalid-feedback">
                        {{ $message == 'The nama must be at least 2 characters.' ? 'isi minimal 2 huruf' : $message }}
                    </span>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('films.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@stop
