<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\Hari;
use App\Models\Pekerjaan;
use Illuminate\Http\Request;

class JadwalpiketController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Siswa::with(['hari', 'pekerjaan'])
            ->whereNotNull('hari_id');

        if ($request->has('hari_id') && $request->hari_id != '') {
            $query->where('hari_id', $request->hari_id);
        }

        $siswas = $query->orderBy('hari_id')->get();
        $haris = Hari::all();

        return view('jadwal.index', compact('siswas', 'haris'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $siswas = Siswa::all();
        $haris = Hari::all();
        $pekerjaans = Pekerjaan::all();

        return view('jadwal.create', compact('siswas', 'haris', 'pekerjaans'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'siswa_id' => 'required|exists:siswas,id',
            'hari_id' => 'required|exists:haris,id',
            'pekerjaan_id' => 'required|exists:pekerjaans,id',
        ]);

        $siswa = Siswa::findOrFail($request->siswa_id);
        $siswa->update([
            'hari_id' => $request->hari_id,
            'pekerjaan_id' => $request->pekerjaan_id,
        ]);

        return redirect()->route('jadwal.index')->with('success', 'Jadwal berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $siswa = Siswa::with(['hari', 'pekerjaan'])->findOrFail($id);
        return view('jadwal.show', compact('siswa'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $siswa = Siswa::findOrFail($id);
        $haris = Hari::all();
        $pekerjaans = Pekerjaan::all();

        return view('jadwal.edit', compact('siswa', 'haris', 'pekerjaans'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'hari_id' => 'required|exists:haris,id',
            'pekerjaan_id' => 'required|exists:pekerjaans,id',
        ]);

        $siswa = Siswa::findOrFail($id);
        $siswa->update([
            'hari_id' => $request->hari_id,
            'pekerjaan_id' => $request->pekerjaan_id,
        ]);

        return redirect()->route('jadwal.index')->with('success', 'Jadwal berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $siswa = Siswa::findOrFail($id);
        $siswa->update([
            'hari_id' => null,
            'pekerjaan_id' => null,
        ]);

        return redirect()->route('jadwal.index')->with('success', 'Jadwal berhasil dihapus.');
    }
}
