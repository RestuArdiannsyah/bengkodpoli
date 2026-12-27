<?php

namespace App\Exports;

use App\Models\Obat;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ObatExport implements FromCollection, WithHeadings
{
    public function collection(): Collection
    {
        return Obat::query()
            ->get(['nama_obat', 'kemasan', 'stok', 'harga'])
            ->map(fn (Obat $obat): array => [
                $obat->nama_obat,
                $obat->kemasan,
                $obat->stok,
                $obat->harga,
            ]);
    }

    public function headings(): array
    {
        return ['Nama Obat', 'Kemasan', 'Stok', 'Harga'];
    }
}
