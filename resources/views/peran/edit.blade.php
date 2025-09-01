@extends('adminlte::page')

@section('title', 'Edit Peran')

@section('content_header')
    <h1>Edit Peran untuk Film: {{ $film->judul }}</h1>
@stop

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('peran.update', $peran->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="cast_id">Pilih Cast</label>
                <select name="cast_id" id="cast_id" class="form-control @error('cast_id') is-invalid @enderror">
                    <option value="">-- Pilih Cast --</option>
                    @foreach($casts as $cast)
                        <option value="{{ $cast->id }}" {{ $peran->cast_id == $cast->id ? 'selected' : '' }}>
                            {{ $cast->nama }}
                        </option>
                    @endforeach
                </select>
                @error('cast_id')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="nama">Nama Peran</label>
                <input type="text" name="nama" id="nama" value="{{ old('nama', $peran->nama) }}"
                       class="form-control @error('nama') is-invalid @enderror">
                @error('nama')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ route('films.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@stop
