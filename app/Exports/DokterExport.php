<?php

namespace App\Exports;

use App\Models\User;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class DokterExport implements FromCollection, WithHeadings
{
    public function collection(): Collection
    {
        return User::query()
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
            ]);
    }

    public function headings(): array
    {
        return ['Nama Dokter', 'Email', 'No. KTP', 'No. HP', 'Alamat', 'Poli'];
    }
}
