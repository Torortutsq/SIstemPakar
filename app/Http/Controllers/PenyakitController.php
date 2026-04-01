<?php

namespace App\Http\Controllers;

use App\Models\Penyakit;
use Illuminate\Http\Request;

class PenyakitController extends Controller
{
    public function index()
    {
        $data = Penyakit::latest()->get();
        return view('penyakit.index', compact('data'));
    }

    public function create()
    {
        return view('penyakit.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_penyakit' => 'required|unique:penyakit,kode_penyakit',
            'nama_penyakit' => 'required',
            'deskripsi' => 'nullable',
            'solusi' => 'nullable',
        ]);

        Penyakit::create([
            'kode_penyakit' => $request->kode_penyakit,
            'nama_penyakit' => $request->nama_penyakit,
            'deskripsi' => $request->deskripsi,
            'solusi' => $request->solusi,
        ]);

        return redirect()->route('penyakit.index')->with('success', 'Data penyakit berhasil ditambahkan');
    }

    public function show(string $id)
    {
        $penyakit = Penyakit::findOrFail($id);
        return view('penyakit.show', compact('penyakit'));
    }

    public function edit(string $id)
    {
        $penyakit = Penyakit::findOrFail($id);
        return view('penyakit.edit', compact('penyakit'));
    }

    public function update(Request $request, string $id)
    {
        $penyakit = Penyakit::findOrFail($id);

        $request->validate([
            'kode_penyakit' => 'required|unique:penyakit,kode_penyakit,' . $penyakit->id_penyakit . ',id_penyakit',
            'nama_penyakit' => 'required',
            'deskripsi' => 'nullable',
            'solusi' => 'nullable',
        ]);

        $penyakit->update([
            'kode_penyakit' => $request->kode_penyakit,
            'nama_penyakit' => $request->nama_penyakit,
            'deskripsi' => $request->deskripsi,
            'solusi' => $request->solusi,
        ]);

        return redirect()->route('penyakit.index')->with('success', 'Data penyakit berhasil diupdate');
    }

    public function destroy(string $id)
    {
        $penyakit = Penyakit::findOrFail($id);
        $penyakit->delete();

        return redirect()->route('penyakit.index')->with('success', 'Data penyakit berhasil dihapus');
    }
}