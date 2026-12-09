<x-layouts.app title="Detail Pemeriksaan">

    @php
        $jadwal = $daftarPoli->jadwalPeriksa;
        $dokter = $jadwal?->dokter;
        $poli = $dokter?->poli;
    @endphp

    {{-- Header --}}
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('pasien.riwayat.index') }}"
            class="inline-flex items-center justify-center w-9 h-9 rounded-lg bg-slate-100 text-slate-500 hover:bg-slate-200 transition">
            <i class="fas fa-arrow-left text-sm"></i>
        </a>
        <h2 class="text-2xl font-bold text-slate-800">
            Detail Pemeriksaan
        </h2>
    </div>

    <div class="w-full flex flex-col gap-5">

        {{-- Informasi Pendaftaran & Pemeriksaan --}}
        <div class="card bg-base-100 shadow-sm rounded-2xl border border-slate-200">
            <div class="card-body p-0">
                <div class="px-6 py-4 border-b border-slate-200">
                    <h3 class="font-bold text-slate-800">Informasi Pendaftaran &amp; Pemeriksaan</h3>
                </div>
                <div class="px-6 py-5 flex flex-col gap-3 text-sm">
                    <div class="flex gap-2">
                        <span class="w-40 text-slate-500 font-medium">Nama Poli</span>
                        <span class="text-slate-800 font-semibold">{{ $poli?->nama_poli ?? '-' }}</span>
                    </div>
                    <div class="flex gap-2">
                        <span class="w-40 text-slate-500 font-medium">Nama Dokter</span>
                        <span class="text-slate-800">{{ $dokter?->nama ?? '-' }}</span>
                    </div>
                    <div class="flex gap-2">
                        <span class="w-40 text-slate-500 font-medium">Jadwal</span>
                        <span class="text-slate-800">
                            @if ($jadwal)
                                {{ $jadwal->hari }}, {{ \Carbon\Carbon::parse($jadwal->jam_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($jadwal->jam_selesai)->format('H:i') }}
                            @else
                                -
                            @endif
                        </span>
                    </div>
                    <div class="flex gap-2">
                        <span class="w-40 text-slate-500 font-medium">No. Antrian</span>
                        <span class="text-slate-800 font-semibold">{{ $daftarPoli->no_antrian }}</span>
                    </div>
                    <div class="flex gap-2">
                        <span class="w-40 text-slate-500 font-medium">Keluhan</span>
                        <span class="text-slate-800">{{ $daftarPoli->keluhan ?: '-' }}</span>
                    </div>
                    <div class="flex gap-2">
                        <span class="w-40 text-slate-500 font-medium">Tanggal Periksa</span>
                        <span class="text-slate-800">{{ \Carbon\Carbon::parse($periksa->tgl_periksa)->format('d/m/Y H:i') }}</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Catatan Dokter --}}
        <div class="card bg-base-100 shadow-sm rounded-2xl border border-slate-200">
            <div class="card-body p-0">
                <div class="px-6 py-4 border-b border-slate-200">
                    <h3 class="font-bold text-slate-800">Catatan Dokter</h3>
                </div>
                <div class="px-6 py-5 text-sm text-slate-700 whitespace-pre-line">
                    {{ $periksa->catatan ?: 'Tidak ada catatan' }}
                </div>
            </div>
        </div>

        {{-- Daftar Obat --}}
        <div class="card bg-base-100 shadow-sm rounded-2xl border border-slate-200">
            <div class="card-body p-0">
                <div class="px-6 py-4 border-b border-slate-200">
                    <h3 class="font-bold text-slate-800">Daftar Obat</h3>
                </div>
                <div class="overflow-x-auto">
                    @if ($periksa->detailPeriksas && $periksa->detailPeriksas->isNotEmpty())
                        <table class="table table-zebra w-full">
                            <thead class="bg-slate-100 text-slate-500 text-xs uppercase tracking-wider">
                                <tr>
                                    <th class="px-6 py-4">#</th>
                                    <th class="px-6 py-4">Nama Obat</th>
                                    <th class="px-6 py-4">Kemasan</th>
                                    <th class="px-6 py-4 text-right">Harga</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($periksa->detailPeriksas as $index => $detail)
                                    <tr class="hover:bg-slate-50 transition">
                                        <td class="px-6 py-4 text-slate-500">{{ $index + 1 }}</td>
                                        <td class="px-6 py-4 font-semibold text-slate-800">{{ $detail->obat?->nama_obat ?? '-' }}</td>
                                        <td class="px-6 py-4 text-slate-500">{{ $detail->obat?->kemasan ?? '-' }}</td>
                                        <td class="px-6 py-4 text-right text-slate-600">
                                            Rp {{ number_format($detail->obat?->harga ?? 0, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <div class="px-6 py-5 text-sm text-slate-400">
                            Tidak ada obat yang diresepkan
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Total Biaya --}}
        <div class="card bg-base-100 shadow-sm rounded-2xl border border-slate-200">
            <div class="card-body px-6 py-5 flex flex-row items-center justify-between gap-4">
                <div>
                    <div class="font-bold text-slate-700">Total Biaya</div>
                    <div class="text-xs text-slate-400">Termasuk biaya jasa pemeriksaan dan obat yang diresepkan</div>
                </div>
                <span class="text-2xl font-bold text-[#2d4499]">
                    Rp {{ number_format($periksa->biaya_periksa, 0, ',', '.') }}
                </span>
            </div>
        </div>

    </div>

</x-layouts.app>
