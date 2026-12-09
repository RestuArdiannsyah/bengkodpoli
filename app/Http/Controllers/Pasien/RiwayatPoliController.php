<?php

namespace App\Http\Controllers\Pasien;

use App\Http\Controllers\Controller;
use App\Models\DaftarPoli;
use Illuminate\Support\Facades\Auth;

class RiwayatPoliController extends Controller
{
    /**
     * Display all poli registrations belonging to the authenticated patient, ordered newest first.
     */
    public function index()
    {
        $riwayatPolis = DaftarPoli::where('id_pasien', Auth::id())
            ->with([
                'jadwalPeriksa.dokter.poli',
                'periksas',
            ])
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();

        return view('pasien.riwayat.index', compact('riwayatPolis'));
    }

    /**
     * Display the examination details for a completed registration owned by the authenticated patient.
     */
    public function show(string $id)
    {
        $daftarPoli = DaftarPoli::where('id_pasien', Auth::id())
            ->with([
                'jadwalPeriksa.dokter.poli',
                'periksas.detailPeriksas.obat',
            ])
            ->findOrFail($id);

        $periksa = $daftarPoli->periksas->sortByDesc('id')->first();

        if (! $periksa) {
            return redirect()
                ->route('pasien.riwayat.index')
                ->with('error', 'Pendaftaran ini belum diperiksa oleh dokter.');
        }

        return view('pasien.riwayat.show', compact('daftarPoli', 'periksa'));
    }
}
