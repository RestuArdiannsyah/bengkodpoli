<?php

namespace App\Http\Controllers\Admin;

use App\Exports\DokterExport;
use App\Exports\ObatExport;
use App\Exports\PasienExport;
use App\Http\Controllers\Controller;
use App\Models\Obat;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ExportController extends Controller
{
    public function dokterExcel(): BinaryFileResponse
    {
        return Excel::download(new DokterExport, 'data-dokter.xlsx');
    }

    public function dokterPdf(): Response
    {
        $rows = User::query()
            ->where('role', 'dokter')
            ->with('poli')
            ->get()
            ->map(fn (User $dokter): array => [
                $dokter->nama,
                $dokter->email,
                $dokter->no_ktp,
                $dokter->no_hp,
                $dokter->alamat,
                $dokter->poli?->nama_poli ?? 'Belum Dipilih',
            ])
            ->all();

        return $this->downloadPdf(
            'Data Dokter',
            ['Nama Dokter', 'Email', 'No. KTP', 'No. HP', 'Alamat', 'Poli'],
            $rows,
            'data-dokter.pdf',
        );
    }

    public function pasienExcel(): BinaryFileResponse
    {
        return Excel::download(new PasienExport, 'data-pasien.xlsx');
    }

    public function pasienPdf(): Response
    {
        $rows = User::query()
            ->where('role', 'pasien')
            ->get(['nama', 'email', 'no_ktp', 'no_hp', 'alamat'])
            ->map(fn (User $pasien): array => [
                $pasien->nama,
                $pasien->email,
                $pasien->no_ktp,
                $pasien->no_hp,
                $pasien->alamat,
            ])
            ->all();

        return $this->downloadPdf(
            'Data Pasien',
            ['Nama Pasien', 'Email', 'No. KTP', 'No. HP', 'Alamat'],
            $rows,
            'data-pasien.pdf',
        );
    }

    public function obatExcel(): BinaryFileResponse
    {
        return Excel::download(new ObatExport, 'data-obat.xlsx');
    }

    public function obatPdf(): Response
    {
        $rows = Obat::query()
            ->get(['nama_obat', 'kemasan', 'stok', 'harga'])
            ->map(fn (Obat $obat): array => [
                $obat->nama_obat,
                $obat->kemasan,
                $obat->stok,
                $obat->harga,
            ])
            ->all();

        return $this->downloadPdf(
            'Data Obat',
            ['Nama Obat', 'Kemasan', 'Stok', 'Harga'],
            $rows,
            'data-obat.pdf',
        );
    }

    /**
     * @param  array<int, string>  $headings
     * @param  array<int, array<int, int|string|null>>  $rows
     */
    private function downloadPdf(string $title, array $headings, array $rows, string $filename): Response
    {
        return Pdf::loadView('admin.exports.table', compact('title', 'headings', 'rows'))
            ->setPaper('a4', 'landscape')
            ->download($filename);
    }
}
