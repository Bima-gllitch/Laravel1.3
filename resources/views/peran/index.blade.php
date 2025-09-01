@extends('adminlte::page')

@section('title', 'Daftar Peran')

@section('content_header')
    <h1 class="mb-3">Daftar Peran</h1>
@stop

@section('content')
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="card-header">
            <strong>List Peran</strong>
        </div>
        <div class="card-body p-0">
            <table class="table table-striped table-hover mb-0">
                <thead>
                    <tr>
                        <th>Nama Cast</th>
                        <th>Nama Peran</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($perans as $peran)
                        <tr>
                            <td>{{ $peran->cast->nama ?? '-' }}</td>
                            <td>{{ $peran->nama }}</td>
                            <td class="text-center">
                                <a href="{{ route('peran.edit', $peran->id) }}" class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <form action="{{ route('peran.destroy', $peran->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin hapus peran ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm">
                                        <i class="fas fa-trash-alt"></i> Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center text-muted">Belum ada data peran.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@stop
