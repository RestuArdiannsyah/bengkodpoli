<?php

namespace Tests\Feature\Pasien;

use App\Models\DaftarPoli;
use App\Models\DetailPeriksa;
use App\Models\JadwalPeriksa;
use App\Models\Obat;
use App\Models\Periksa;
use App\Models\Poli;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class RiwayatPoliTest extends TestCase
{
    use RefreshDatabase;

    private function createUser(string $role, array $overrides = []): User
    {
        static $counter = 0;
        $counter++;

        return User::create(array_merge([
            'nama' => ucfirst($role) . ' ' . $counter,
            'alamat' => 'Jl. Contoh No. ' . $counter,
            'no_ktp' => '33740000000000' . str_pad((string) $counter, 2, '0', STR_PAD_LEFT),
            'no_hp' => '0812345678' . str_pad((string) $counter, 2, '0', STR_PAD_LEFT),
            'no_rm' => $role === 'pasien' ? '202612-' . str_pad((string) $counter, 3, '0', STR_PAD_LEFT) : null,
            'role' => $role,
            'email' => $role . $counter . '@example.com',
            'password' => Hash::make('password'),
        ], $overrides));
    }

    public function test_patient_sees_only_own_registrations_ordered_newest_first(): void
    {
        $this->withoutVite();

        $poliLama = Poli::create(['nama_poli' => 'Poli Umum', 'keterangan' => 'Umum']);
        $poliBaru = Poli::create(['nama_poli' => 'Poli Gigi', 'keterangan' => 'Gigi']);

        $dokterLama = $this->createUser('dokter', ['nama' => 'Dr. Lama', 'id_poli' => $poliLama->id]);
        $dokterBaru = $this->createUser('dokter', ['nama' => 'Dr. Baru', 'id_poli' => $poliBaru->id]);

        $jadwalLama = JadwalPeriksa::create([
            'id_dokter' => $dokterLama->id,
            'hari' => 'Senin',
            'jam_mulai' => '08:00',
            'jam_selesai' => '10:00',
        ]);
        $jadwalBaru = JadwalPeriksa::create([
            'id_dokter' => $dokterBaru->id,
            'hari' => 'Rabu',
            'jam_mulai' => '13:00',
            'jam_selesai' => '15:00',
        ]);

        $pasien = $this->createUser('pasien');
        $pasienLain = $this->createUser('pasien');

        $daftarLama = DaftarPoli::create([
            'id_pasien' => $pasien->id,
            'id_jadwal' => $jadwalLama->id,
            'keluhan' => 'Demam',
            'no_antrian' => 1,
        ]);
        $daftarLama->forceFill([
            'created_at' => now()->subDays(2),
            'updated_at' => now()->subDays(2),
        ])->save();

        $daftarBaru = DaftarPoli::create([
            'id_pasien' => $pasien->id,
            'id_jadwal' => $jadwalBaru->id,
            'keluhan' => 'Sakit gigi',
            'no_antrian' => 2,
        ]);

        DaftarPoli::create([
            'id_pasien' => $pasienLain->id,
            'id_jadwal' => $jadwalLama->id,
            'keluhan' => 'Keluhan pasien lain',
            'no_antrian' => 9,
        ]);

        Periksa::create([
            'id_daftar_poli' => $daftarLama->id,
            'tgl_periksa' => now()->subDay(),
            'catatan' => 'Minum air putih',
            'biaya_periksa' => 165000,
        ]);

        $response = $this->actingAs($pasien)->get(route('pasien.riwayat.index'));

        $response->assertOk();
        $response->assertSeeInOrder([
            'Poli Gigi',
            'Dr. Baru',
            'Rabu, 13:00 - 15:00',
            'Belum Diperiksa',
            'Poli Umum',
            'Dr. Lama',
            'Senin, 08:00 - 10:00',
            'Sudah Diperiksa',
        ]);
        $response->assertSee(route('pasien.riwayat.show', $daftarLama->id));
        $response->assertDontSee(route('pasien.riwayat.show', $daftarBaru->id));
        $response->assertDontSee('Keluhan pasien lain');
    }

    public function test_patient_can_view_examination_detail_for_completed_registration(): void
    {
        $this->withoutVite();

        $poli = Poli::create(['nama_poli' => 'Poli Anak', 'keterangan' => 'Anak']);
        $dokter = $this->createUser('dokter', ['nama' => 'Dr. Budi', 'id_poli' => $poli->id]);
        $jadwal = JadwalPeriksa::create([
            'id_dokter' => $dokter->id,
            'hari' => 'Selasa',
            'jam_mulai' => '09:00',
            'jam_selesai' => '11:00',
        ]);
        $pasien = $this->createUser('pasien');

        $daftarPoli = DaftarPoli::create([
            'id_pasien' => $pasien->id,
            'id_jadwal' => $jadwal->id,
            'keluhan' => 'Batuk pilek',
            'no_antrian' => 3,
        ]);

        $obat1 = Obat::create([
            'nama_obat' => 'Paracetamol',
            'kemasan' => 'Tablet 500mg',
            'harga' => 12000,
        ]);
        $obat2 = Obat::create([
            'nama_obat' => 'Ambroxol',
            'kemasan' => 'Sirup 60ml',
            'harga' => 18000,
        ]);

        $periksa = Periksa::create([
            'id_daftar_poli' => $daftarPoli->id,
            'tgl_periksa' => now(),
            'catatan' => 'Istirahat cukup selama 3 hari',
            'biaya_periksa' => 180000,
        ]);

        DetailPeriksa::create(['id_periksa' => $periksa->id, 'id_obat' => $obat1->id]);
        DetailPeriksa::create(['id_periksa' => $periksa->id, 'id_obat' => $obat2->id]);

        $response = $this->actingAs($pasien)->get(route('pasien.riwayat.show', $daftarPoli->id));

        $response->assertOk();
        $response->assertSee('Poli Anak');
        $response->assertSee('Dr. Budi');
        $response->assertSee('Istirahat cukup selama 3 hari');
        $response->assertSee('Paracetamol');
        $response->assertSee('Ambroxol');
        $response->assertSee('Rp 180.000');
    }

    public function test_patient_cannot_view_unexamined_or_other_patients_detail(): void
    {
        $this->withoutVite();

        $poli = Poli::create(['nama_poli' => 'Poli Mata', 'keterangan' => 'Mata']);
        $dokter = $this->createUser('dokter', ['id_poli' => $poli->id]);
        $jadwal = JadwalPeriksa::create([
            'id_dokter' => $dokter->id,
            'hari' => 'Kamis',
            'jam_mulai' => '08:00',
            'jam_selesai' => '12:00',
        ]);

        $pasienA = $this->createUser('pasien');
        $pasienB = $this->createUser('pasien');

        $belumDiperiksa = DaftarPoli::create([
            'id_pasien' => $pasienA->id,
            'id_jadwal' => $jadwal->id,
            'keluhan' => 'Mata merah',
            'no_antrian' => 1,
        ]);

        $milikPasienB = DaftarPoli::create([
            'id_pasien' => $pasienB->id,
            'id_jadwal' => $jadwal->id,
            'keluhan' => 'Rabun jauh',
            'no_antrian' => 2,
        ]);

        Periksa::create([
            'id_daftar_poli' => $milikPasienB->id,
            'tgl_periksa' => now(),
            'catatan' => 'Resep kacamata',
            'biaya_periksa' => 150000,
        ]);

        $this->actingAs($pasienA)
            ->get(route('pasien.riwayat.show', $belumDiperiksa->id))
            ->assertRedirect(route('pasien.riwayat.index'));

        $this->actingAs($pasienA)
            ->get(route('pasien.riwayat.show', $milikPasienB->id))
            ->assertNotFound();

        $this->actingAs($dokter)
            ->get(route('pasien.riwayat.index'))
            ->assertForbidden();
    }
}
