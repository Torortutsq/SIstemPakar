<?php

namespace App\Http\Controllers;

use App\Models\Rule;
use App\Models\Penyakit;
use Illuminate\Http\Request;

class RuleController extends Controller
{
    public function index()
    {
        $data = Rule::with('penyakit')->latest()->get();
        return view('rules.index', compact('data'));
    }

    public function create()
    {
        $penyakit = Penyakit::all();
        return view('rules.create', compact('penyakit'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_penyakit' => 'required|exists:penyakit,id_penyakit',
            'nama_rule' => 'required',
            'keterangan' => 'nullable',
        ]);

        Rule::create([
            'id_penyakit' => $request->id_penyakit,
            'nama_rule' => $request->nama_rule,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->route('rules.index')->with('success', 'Data rule berhasil ditambahkan');
    }

    public function show(string $id)
    {
        $rule = Rule::with(['penyakit', 'ruleDetails.gejala'])->findOrFail($id);
        return view('rules.show', compact('rule'));
    }

    public function edit(string $id)
    {
        $rule = Rule::findOrFail($id);
        $penyakit = Penyakit::all();
        return view('rules.edit', compact('rule', 'penyakit'));
    }

    public function update(Request $request, string $id)
    {
        $rule = Rule::findOrFail($id);

        $request->validate([
            'id_penyakit' => 'required|exists:penyakit,id_penyakit',
            'nama_rule' => 'required',
            'keterangan' => 'nullable',
        ]);

        $rule->update([
            'id_penyakit' => $request->id_penyakit,
            'nama_rule' => $request->nama_rule,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->route('rules.index')->with('success', 'Data rule berhasil diupdate');
    }

    public function destroy(string $id)
    {
        $rule = Rule::findOrFail($id);
        $rule->delete();

        return redirect()->route('rules.index')->with('success', 'Data rule berhasil dihapus');
    }
}