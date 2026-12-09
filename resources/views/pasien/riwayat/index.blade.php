<x-layouts.app title="Riwayat Pendaftaran Poli">

    {{-- Header --}}
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-slate-800">
            Riwayat Pendaftaran Poli
        </h2>

        <a href="{{ route('pasien.daftar') }}"
            class="inline-flex items-center gap-2 px-5 py-2.5 bg-primary hover:bg-primary/90 text-white rounded-xl text-sm font-semibold transition">
            <i class="fas fa-plus text-xs"></i>
            Daftar Poli
        </a>
    </div>

    {{-- Card --}}
    <div class="card bg-base-100 shadow-md rounded-2 border">
        <div class="card-body p-0">

            <div class="overflow-x-auto">
                <table class="table table-zebra w-full">

                    {{-- Head --}}
                    <thead class="bg-slate-100 text-slate-500 text-xs uppercase tracking-wider">
                        <tr>
                            <th class="px-6 py-4">No</th>
                            <th class="px-6 py-4">Nama Poli</th>
                            <th class="px-6 py-4">Nama Dokter</th>
                            <th class="px-6 py-4">Tanggal Jadwal</th>
                            <th class="px-6 py-4">No. Antrian</th>
                            <th class="px-6 py-4">Status Pemeriksaan</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>

                    {{-- Body --}}
                    <tbody>
                        @forelse ($riwayatPolis as $daftar)
                        @php
                            $sudahDiperiksa = $daftar->periksas->isNotEmpty();
                            $jadwal = $daftar->jadwalPeriksa;
                            $dokter = $jadwal?->dokter;
                            $poli = $dokter?->poli;
                        @endphp
                        <tr class="hover:bg-slate-50 transition">

                            <td class="px-6 py-4 text-slate-500">
                                {{ $loop->iteration }}
                            </td>

                            <td class="px-6 py-4 font-semibold text-slate-800">
                                {{ $poli?->nama_poli ?? '-' }}
                            </td>

                            <td class="px-6 py-4 text-slate-700">
                                {{ $dokter?->nama ?? '-' }}
                            </td>

                            <td class="px-6 py-4 text-slate-600">
                                @if ($jadwal)
                                    <div class="font-medium text-slate-800">
                                        {{ $jadwal->hari }}, {{ \Carbon\Carbon::parse($jadwal->jam_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($jadwal->jam_selesai)->format('H:i') }}
                                    </div>
                                @else
                                    <div>-</div>
                                @endif
                                @if ($daftar->created_at)
                                    <div class="text-xs text-slate-400">
                                        Daftar: {{ $daftar->created_at->format('d/m/Y H:i') }}
                                    </div>
                                @endif
                            </td>

                            <td class="px-6 py-4 font-semibold text-slate-700">
                                {{ $daftar->no_antrian }}
                            </td>

                            <td class="px-6 py-4">
                                @if ($sudahDiperiksa)
                                    <span class="badge bg-green-100 text-green-700 border border-green-200 rounded-lg px-3 py-1 text-xs font-semibold">
                                        <i class="fas fa-circle-check mr-1"></i>Sudah Diperiksa
                                    </span>
                                @else
                                    <span class="badge bg-amber-100 text-amber-700 border border-amber-200 rounded-lg px-3 py-1 text-xs font-semibold">
                                        <i class="fas fa-clock mr-1"></i>Belum Diperiksa
                                    </span>
                                @endif
                            </td>

                            <td class="px-6 py-4 text-right">
                                @if ($sudahDiperiksa)
                                    <a href="{{ route('pasien.riwayat.show', $daftar->id) }}"
                                        class="btn btn-sm bg-blue-500 hover:bg-blue-600 text-white border-none rounded-lg px-4">
                                        <i class="fas fa-eye"></i>
                                        Detail
                                    </a>
                                @else
                                    <span class="text-xs text-slate-400">-</span>
                                @endif
                            </td>

                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-14 text-slate-400">
                                <div class="flex flex-col items-center justify-center gap-2">
                                    <i class="fas fa-inbox text-3xl"></i>
                                    <span>Belum ada riwayat pendaftaran poli</span>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

        </div>
    </div>

</x-layouts.app>
