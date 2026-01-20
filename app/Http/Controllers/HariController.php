<?php

namespace App\Http\Controllers;

use App\Models\Hari;
use Illuminate\Http\Request;

class HariController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Hari::query();

        if ($request->has('search') && $request->search != '') {
            $query->where('nama_hari', 'like', '%' . $request->search . '%');
        }

        $haris = $query->get();
        return view('hari.index', compact('haris'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('hari.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_hari' => 'required|unique:haris,nama_hari',
        ]);

        Hari::create($request->all());

        return redirect()->route('hari.index')->with('success', 'Hari berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Hari $hari)
    {
        return view('hari.show', compact('hari'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Hari $hari)
    {
        return view('hari.edit', compact('hari'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Hari $hari)
    {
        $request->validate([
            'nama_hari' => 'required|unique:haris,nama_hari,' . $hari->id,
        ]);

        $hari->update($request->all());

        return redirect()->route('hari.index')->with('success', 'Hari berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Hari $hari)
    {
        $hari->delete();
        return redirect()->route('hari.index')->with('success', 'Hari berhasil dihapus.');
    }
}
