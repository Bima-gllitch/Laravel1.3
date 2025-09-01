@extends('film.index')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title">Ringkasan & Poster Film</h3>
        <a href="{{ route('films.index') }}" class="btn btn-primary btn-sm float-right">Kembali ke Daftar Film</a>
    </div>
    <div class="card-body">
        <table class="table table-bordered table-hover">
            <thead class="table-light">
                <tr>
                    <th>Ringkasan</th>
                    <th>Poster</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
             @foreach ($films as $film)
<tr>
    <td>{{ $film->ringkasan }}</td>
    <td>
        <img src="{{ asset('storage/' . $film->poster) }}" alt="Poster" width="100" class="img-thumbnail poster-hover">
    </td>
    <td>
        <a href="{{ route('films.edit', $film->id) }}"> 
        <button class="btn btn-sm btn-warning mb-1">
        <i class="fas fa-edit">Edit</i>
        <form action="{{ route('films.destroy', $film->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin hapus film ini?')">
            @csrf
            @method('DELETE')
           <button class="btn btn-sm btn-danger">
           <i class="fas fa-trash-alt">Hapus</i>
        </form>
    </td>
</tr>
@endforeach

 </tbody>
 </table>
    </div>
</div>
 <div class="d-flex justify-content-center mt-3">
    <nav aria-label="Page navigation">
        <ul class="pagination">
            @if ($films->onFirstPage())
                <li class="page-item disabled">
                    <span class="page-link">&laquo; Previous</span>
                </li>
            @else
                <li class="page-item">
                    <a class="page-link" href="{{ $films->previousPageUrl() }}" rel="prev">&laquo; Previous</a>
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
@stop