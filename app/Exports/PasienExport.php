<?php

namespace App\Exports;

use App\Models\User;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class PasienExport implements FromCollection, WithHeadings
{
    public function collection(): Collection
    {
        return User::query()
            ->where('role', 'pasien')
            ->get(['nama', 'email', 'no_ktp', 'no_hp', 'alamat'])
            ->map(fn (User $pasien): array => [
                $pasien->nama,
                $pasien->email,
                $pasien->no_ktp,
                $pasien->no_hp,
                $pasien->alamat,
            ]);
    }

    public function headings(): array
    {
        return ['Nama Pasien', 'Email', 'No. KTP', 'No. HP', 'Alamat'];
    }
}
