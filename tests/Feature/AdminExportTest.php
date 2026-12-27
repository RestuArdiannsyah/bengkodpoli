<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AdminExportTest extends TestCase
{
    use RefreshDatabase;

    public static function exportRoutes(): array
    {
        return [
            'dokter Excel' => ['admin.exports.dokter.excel', 'data-dokter.xlsx'],
            'dokter PDF' => ['admin.exports.dokter.pdf', 'data-dokter.pdf'],
            'pasien Excel' => ['admin.exports.pasien.excel', 'data-pasien.xlsx'],
            'pasien PDF' => ['admin.exports.pasien.pdf', 'data-pasien.pdf'],
            'obat Excel' => ['admin.exports.obat.excel', 'data-obat.xlsx'],
            'obat PDF' => ['admin.exports.obat.pdf', 'data-obat.pdf'],
        ];
    }

    #[DataProvider('exportRoutes')]
    public function test_admin_can_download_each_export(string $routeName, string $filename): void
    {
        $this->withoutVite();
        $admin = $this->createUser('admin');

        $this->actingAs($admin)
            ->get(route($routeName))
            ->assertDownload($filename);
    }

    public function test_non_admin_cannot_download_admin_exports(): void
    {
        $this->actingAs($this->createUser('dokter'))
            ->get(route('admin.exports.obat.excel'))
            ->assertForbidden();
    }

    public function test_guest_is_redirected_from_admin_exports(): void
    {
        $this->get(route('admin.exports.obat.pdf'))
            ->assertRedirect(route('login'));
    }

    public function test_medicine_stock_is_stored_and_required_when_creating(): void
    {
        $admin = $this->createUser('admin');
        $this->actingAs($admin)
            ->post(route('obat.store'), [
                'nama_obat' => 'Paracetamol',
                'kemasan' => 'Tablet',
                'stok' => 25,
                'harga' => 12000,
            ])
            ->assertRedirect(route('obat.index'));

        $this->assertDatabaseHas('obat', [
            'nama_obat' => 'Paracetamol',
            'stok' => 25,
        ]);
    }

    public function test_medicine_stock_cannot_be_negative(): void
    {
        $this->actingAs($this->createUser('admin'))
            ->post(route('obat.store'), [
                'nama_obat' => 'Paracetamol',
                'kemasan' => 'Tablet',
                'stok' => -1,
                'harga' => 12000,
            ])
            ->assertSessionHasErrors('stok');

        $this->assertDatabaseMissing('obat', [
            'nama_obat' => 'Paracetamol',
        ]);
    }

    private function createUser(string $role): User
    {
        static $counter = 0;
        $counter++;

        return User::create([
            'nama' => ucfirst($role).' '.$counter,
            'role' => $role,
            'email' => $role.$counter.'@example.com',
            'password' => 'password',
        ]);
    }
}
