@extends('adminlte::page')

@section('title', 'Tambah Cast')

@section('content_header')
    <h1 class="text-center mb-4">Tambah Cast</h1>
@stop

@section('content')


    <div class="card-form">
        <h2>Formulir Cast Baru</h2>
        <form action="{{ url('/cast') }}" method="POST">
            @csrf

            <div class="form-group mb-3">
                <label for="id">ID</label>
                <input type="text" class="form-control" name="id" required>
            </div>

            <div class="form-group mb-3">
                <label for="nama">Nama</label>
                <input type="text" class="form-control" name="nama" required>
            </div>

            <div class="form-group mb-3">
                <label for="umur">Umur</label>
                <input type="text" class="form-control" name="umur" required>
            </div>

            <div class="form-group mb-4">
                <label for="bio">Bio</label>
                <textarea class="form-control" name="bio" rows="4"></textarea>
            </div>

            <div class="btn-group">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ url('/cast') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>
@stop
