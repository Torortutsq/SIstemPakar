<?php

namespace App\Http\Controllers;

use App\Models\RuleDetail;
use App\Models\Rule;
use App\Models\Gejala;
use Illuminate\Http\Request;

class RuleDetailController extends Controller
{
    public function index()
    {
        $data = RuleDetail::with(['rule.penyakit', 'gejala'])->latest()->get();
        return view('rule_details.index', compact('data'));
    }

    public function create()
    {
        $rules = Rule::with('penyakit')->get();
        $gejala = Gejala::all();

        return view('rule_details.create', compact('rules', 'gejala'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_rule' => 'required|exists:rules,id_rule',
            'id_gejala' => 'required|exists:gejala,id_gejala',
            'cf_pakar' => 'required|numeric|min:0|max:1',
        ]);

        RuleDetail::create([
            'id_rule' => $request->id_rule,
            'id_gejala' => $request->id_gejala,
            'cf_pakar' => $request->cf_pakar,
        ]);

        return redirect()->route('rule-details.index')->with('success', 'Rule detail berhasil ditambahkan');
    }

    public function show(string $id)
    {
        $ruleDetail = RuleDetail::with(['rule.penyakit', 'gejala'])->findOrFail($id);
        return view('rule_details.show', compact('ruleDetail'));
    }

    public function edit(string $id)
    {
        $ruleDetail = RuleDetail::findOrFail($id);
        $rules = Rule::with('penyakit')->get();
        $gejala = Gejala::all();

        return view('rule_details.edit', compact('ruleDetail', 'rules', 'gejala'));
    }

    public function update(Request $request, string $id)
    {
        $ruleDetail = RuleDetail::findOrFail($id);

        $request->validate([
            'id_rule' => 'required|exists:rules,id_rule',
            'id_gejala' => 'required|exists:gejala,id_gejala',
            'cf_pakar' => 'required|numeric|min:0|max:1',
        ]);

        $ruleDetail->update([
            'id_rule' => $request->id_rule,
            'id_gejala' => $request->id_gejala,
            'cf_pakar' => $request->cf_pakar,
        ]);

        return redirect()->route('rule-details.index')->with('success', 'Rule detail berhasil diupdate');
    }

    public function destroy(string $id)
    {
        $ruleDetail = RuleDetail::findOrFail($id);
        $ruleDetail->delete();

        return redirect()->route('rule-details.index')->with('success', 'Rule detail berhasil dihapus');
    }
}