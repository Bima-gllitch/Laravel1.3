<?php

namespace App\Http\Controllers;

use App\Models\Peran;
use App\Models\Cast;
use App\Models\Film;
use Illuminate\Http\Request;
use App\Http\Requests\StorePeranRequest;
use App\Http\Requests\UpdatePeranRequest;

class PeranController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $perans = Peran::with(['film', 'cast'])->get();
        return view('peran.index', compact('perans'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create($filmId)
    {
        $film = Film::findOrFail($filmId);
        $casts = Cast::all();
        return view('peran.create', compact('film', 'casts'));
    }

    public function store(Request $request, $filmId)
    {
        $request->validate([
            'cast_id' => 'required|exists:casts,id',
            'nama' => 'required|string',
        ]);

        Peran::create([
            'film_id' => $filmId,
            'cast_id' => $request->cast_id,
            'nama' => $request->nama,
        ]);

        return redirect()->route('films.index')->with('success', 'Peran berhasil ditambahkan');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Peran $peran)
    {
        $casts = Cast::all();
        return view('peran.edit', compact('peran', 'casts'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePeranRequest $request, Peran $peran)
    {
        $peran->update($request->validated());
        return redirect()->route('films.index')->with('success', 'Peran berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Peran $peran)
    {
        $peran->delete();
        return redirect()->route('films.index')->with('success', 'Peran berhasil dihapus');
    }
    public function __construct()
{
    $this->middleware(['auth','role:admin']);  // semua aksi khusus admin
}

}
