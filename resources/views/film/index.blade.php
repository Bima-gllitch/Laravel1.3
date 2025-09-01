@extends('adminlte::page')

@section('title', 'Daftar Film')

@section('content_header')
    <h1 class="mb-3">Daftar Film</h1>
    
    {{-- 🔹 Tombol Tambah Film hanya untuk Admin --}}
    @if(auth()->user()->role_id == 1)
        <a href="{{ route('films.create') }}" class="btn btn-success btn-sm">
            <i class=""></i>+ Tambah Film
        </a>
    @endif
@stop

@section('content')
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span><strong>List Film</strong></span>
            <a href="{{ route('film.ringkasan') }}" class="btn btn-info btn-sm">
                <i class=""></i> Lihat Ringkasan & Poster
            </a>
        </div>
        <div class="card-body p-0">
            <table class="table table-striped table-hover mb-0">
                <thead>
                    <tr>
                        <th>Judul</th>
                        <th>Tahun</th>
                        <th>Genre</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($films as $film)
                        <tr>
                            <td>
                                {{ $film->judul }}
                                
                                {{-- Peran-peran film --}}
                                @if($film->perans->count())
                                    <div class="mt-2">
                                        <strong>Peran:</strong>
                                        <ul class="mb-1">
                                            @foreach($film->perans as $peran)
                                                <li>{{ $peran->cast->nama }} sebagai <strong>{{ $peran->nama }}</strong></li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                            </td>
                            <td>{{ $film->tahun }}</td>
                            <td>{{ $film->genre->nama ?? '-' }}</td>
                            <td class="text-center">
                                {{-- 🔹 Aksi hanya untuk Admin --}}
                                @if(auth()->user()->role_id == 1)
                                    <a href="{{ route('films.edit', $film) }}" class="btn btn-warning btn-sm mb-1">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>

                                    <a href="{{ route('peran.create', $film->id) }}" class="btn btn-primary btn-sm mb-1">
                                        <i class="fas fa-user-plus"></i> Tambah Peran
                                    </a>

                                    <form action="{{ route('films.destroy', $film) }}" method="POST" class="d-inline"
                                        onsubmit="return confirm('Yakin ingin hapus film ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger btn-sm">
                                            <i class="fas fa-trash-alt"></i> Hapus
                                        </button>
                                    </form>
                                @else
                                    <span class="badge bg-secondary">Hanya bisa melihat</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted">Belum ada data film.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-center mt-3">
            <nav aria-label="Page navigation">
                <ul class="pagination">
                    @if ($films->onFirstPage())
                        <li class="page-item disabled">
                            <span class="page-link">&laquo; Back</span>
                        </li>
                    @else
                        <li class="page-item">
                            <a class="page-link" href="{{ $films->previousPageUrl() }}" rel="prev">&laquo; Back</a>
                        </li>
                    @endif

                    @foreach ($films->getUrlRange(1, $films->lastPage()) as $page => $url)
                        <li class="page-item {{ $page == $films->currentPage() ? 'active' : '' }}">
                            <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                        </li>
                    @endforeach

                    @if ($films->hasMorePages())
                        <li class="page-item">
                            <a class="page-link" href="{{ $films->nextPageUrl() }}" rel="next">Next &raquo;</a>
                        </li>
                    @else
                        <li class="page-item disabled">
                            <span class="page-link">Next &raquo;</span>
                        </li>
                    @endif
                </ul>
            </nav>
        </div>
    </div>
@stop
