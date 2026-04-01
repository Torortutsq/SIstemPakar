<?php

namespace App\Http\Controllers;

use App\Models\Gejala;
use Illuminate\Http\Request;

class GejalaController extends Controller
{
    public function index()
    {
        $data = Gejala::latest()->get();
        return view('gejala.index', compact('data'));
    }

    public function create()
    {
        return view('gejala.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_gejala' => 'required|unique:gejala,kode_gejala',
            'nama_gejala' => 'required',
            'deskripsi' => 'nullable',
        ]);

        Gejala::create([
            'kode_gejala' => $request->kode_gejala,
            'nama_gejala' => $request->nama_gejala,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()->route('gejala.index')->with('success', 'Data gejala berhasil ditambahkan');
    }

    public function show(string $id)
    {
        $gejala = Gejala::findOrFail($id);
        return view('gejala.show', compact('gejala'));
    }

    public function edit(string $id)
    {
        $gejala = Gejala::findOrFail($id);
        return view('gejala.edit', compact('gejala'));
    }

    public function update(Request $request, string $id)
    {
        $gejala = Gejala::findOrFail($id);

        $request->validate([
            'kode_gejala' => 'required|unique:gejala,kode_gejala,' . $gejala->id_gejala . ',id_gejala',
            'nama_gejala' => 'required',
            'deskripsi' => 'nullable',
        ]);

        $gejala->update([
            'kode_gejala' => $request->kode_gejala,
            'nama_gejala' => $request->nama_gejala,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()->route('gejala.index')->with('success', 'Data gejala berhasil diupdate');
    }

    public function destroy(string $id)
    {
        $gejala = Gejala::findOrFail($id);
        $gejala->delete();

        return redirect()->route('gejala.index')->with('success', 'Data gejala berhasil dihapus');
    }
}