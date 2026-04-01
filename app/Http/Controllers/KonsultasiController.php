<?php

namespace App\Http\Controllers;

use App\Models\Gejala;
use App\Models\Konsultasi;
use App\Models\KonsultasiDetail;
use App\Models\Rule;
use App\Models\HasilDiagnosa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KonsultasiController extends Controller
{
    private function isAdmin(): bool
    {
        return auth()->check() && strtolower(trim((string) auth()->user()->role)) === 'admin';
    }

    public function index()
    {
        $query = Konsultasi::with(['user', 'hasilDiagnosa.penyakit'])->latest();

        if (!$this->isAdmin()) {
            $query->where('id_user', auth()->id());
        }

        $riwayat = $query->get();

        return view('konsultasi.index', compact('riwayat'));
    }

    public function create()
    {
        $gejala = Gejala::all();
        return view('konsultasi.create', compact('gejala'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal_konsultasi' => 'required|date',
            'gejala' => 'required|array|min:1',
            'gejala.*' => 'exists:gejala,id_gejala',
            'cf_user' => 'required|array',
        ]);

        DB::beginTransaction();

        try {
            $konsultasi = Konsultasi::create([
                'id_user' => auth()->id(),
                'tanggal_konsultasi' => $request->tanggal_konsultasi,
                'catatan' => $request->catatan,
            ]);

            $selectedGejala = collect($request->gejala)
                ->map(fn ($id) => (int) $id)
                ->toArray();

            foreach ($selectedGejala as $idGejala) {
                KonsultasiDetail::create([
                    'id_konsultasi' => $konsultasi->id_konsultasi,
                    'id_gejala' => $idGejala,
                    'cf_user' => (float) ($request->cf_user[$idGejala] ?? 0),
                ]);
            }

            $rules = Rule::with(['ruleDetails'])->get();
            $hasilKandidat = [];

            foreach ($rules as $rule) {
                $totalGejalaRule = $rule->ruleDetails->count();

                if ($totalGejalaRule === 0) {
                    continue;
                }

                $matchedDetails = $rule->ruleDetails->filter(function ($detail) use ($selectedGejala, $request) {
                    $cfUser = (float) ($request->cf_user[$detail->id_gejala] ?? 0);

                    return in_array((int) $detail->id_gejala, $selectedGejala, true) && $cfUser > 0;
                });

                $matchedCount = $matchedDetails->count();
                $minimumMatch = max(2, (int) ceil($totalGejalaRule * 0.4));

                if ($matchedCount < $minimumMatch) {
                    continue;
                }

                $cfGabungan = 0;
                $first = true;

                foreach ($matchedDetails as $detail) {
                    $cfUser = (float) ($request->cf_user[$detail->id_gejala] ?? 0);
                    $cfPakar = (float) $detail->cf_pakar;
                    $cfEvidence = $cfUser * $cfPakar;

                    if ($first) {
                        $cfGabungan = $cfEvidence;
                        $first = false;
                    } else {
                        $cfGabungan = $cfGabungan + ($cfEvidence * (1 - $cfGabungan));
                    }
                }

                $matchRatio = $matchedCount / $totalGejalaRule;
                $finalCF = $cfGabungan * $matchRatio;

                if ($finalCF < 0.30) {
                    continue;
                }

                $hasilKandidat[] = [
                    'id_penyakit' => $rule->id_penyakit,
                    'nilai_cf' => round($finalCF, 4),
                    'persentase' => round($finalCF * 100, 2),
                    'status_hasil' => $this->getStatusHasil($finalCF),
                ];
            }

            usort($hasilKandidat, function ($a, $b) {
                return $b['nilai_cf'] <=> $a['nilai_cf'];
            });

            $hasilKandidat = array_slice($hasilKandidat, 0, 3);

            foreach ($hasilKandidat as $hasil) {
                HasilDiagnosa::create([
                    'id_konsultasi' => $konsultasi->id_konsultasi,
                    'id_penyakit' => $hasil['id_penyakit'],
                    'nilai_cf' => $hasil['nilai_cf'],
                    'persentase' => $hasil['persentase'],
                    'status_hasil' => $hasil['status_hasil'],
                ]);
            }

            DB::commit();

            return redirect()->route('konsultasi.show', $konsultasi->id_konsultasi)
                ->with('success', 'Konsultasi berhasil diproses');
        } catch (\Throwable $th) {
            DB::rollBack();

            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan: ' . $th->getMessage());
        }
    }

    public function show(string $id)
    {
        $query = Konsultasi::with([
            'user',
            'konsultasiDetails.gejala',
            'hasilDiagnosa.penyakit'
        ])->where('id_konsultasi', $id);

        if (!$this->isAdmin()) {
            $query->where('id_user', auth()->id());
        }

        $konsultasi = $query->firstOrFail();

        return view('konsultasi.show', compact('konsultasi'));
    }

    public function edit(string $id)
    {
        abort(404);
    }

    public function update(Request $request, string $id)
    {
        abort(404);
    }

    public function destroy(string $id)
    {
        $query = Konsultasi::where('id_konsultasi', $id);

        if (!$this->isAdmin()) {
            $query->where('id_user', auth()->id());
        }

        $konsultasi = $query->firstOrFail();
        $konsultasi->delete();

        return redirect()->route('konsultasi.index')->with('success', 'Riwayat konsultasi berhasil dihapus');
    }

    private function getStatusHasil(float $cf): string
    {
        if ($cf >= 0.80) {
            return 'Sangat kuat';
        } elseif ($cf >= 0.60) {
            return 'Kuat';
        } elseif ($cf >= 0.40) {
            return 'Sedang';
        } else {
            return 'Lemah';
        }
    }
}