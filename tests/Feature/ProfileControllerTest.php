<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ProfileControllerTest extends TestCase
{
    use RefreshDatabase;

    private function createUser(string $role): User
    {
        static $counter = 0;
        $counter++;

        return User::create([
            'nama' => ucfirst($role).' '.$counter,
            'role' => $role,
            'email' => $role.$counter.'@example.com',
            'password' => 'password-lama',
        ]);
    }

    public static function roles(): array
    {
        return [
            'admin' => ['admin'],
            'dokter' => ['dokter'],
            'pasien' => ['pasien'],
        ];
    }

    #[DataProvider('roles')]
    public function test_each_role_can_view_profile_and_change_password(string $role): void
    {
        $this->withoutVite();
        $user = $this->createUser($role);

        $this->actingAs($user)
            ->get(route('profile.edit'))
            ->assertOk()
            ->assertSee('name="current_password"', false)
            ->assertSee('name="password"', false)
            ->assertSee('minlength="6"', false)
            ->assertSee('name="password_confirmation"', false)
            ->assertSee(route('profile.edit'), false)
            ->assertSee('Menu '.ucfirst($role));

        $this->actingAs($user)
            ->put(route('profile.password.update'), [
                'current_password' => 'password-lama',
                'password' => 'password-baru',
                'password_confirmation' => 'password-baru',
            ])
            ->assertRedirect(route('profile.edit'))
            ->assertSessionHas('success', 'Password berhasil diganti.');

        $this->assertSame(true, Hash::check('password-baru', $user->fresh()->password));
    }

    public function test_current_password_must_be_correct(): void
    {
        $user = $this->createUser('pasien');
        $this->withoutVite();

        $this->actingAs($user)
            ->put(route('profile.password.update'), [
                'current_password' => 'password-salah',
                'password' => 'password-baru',
                'password_confirmation' => 'password-baru',
            ])
            ->assertSessionHasErrors([
                'current_password' => 'Password lama tidak sesuai.',
            ]);

        $this->get(route('profile.edit'))
            ->assertOk()
            ->assertSee('Password lama tidak sesuai.');

        $this->assertSame(true, Hash::check('password-lama', $user->fresh()->password));
    }

    public function test_password_confirmation_error_is_attached_to_confirmation_field(): void
    {
        $user = $this->createUser('dokter');
        $this->withoutVite();

        $this->actingAs($user)
            ->put(route('profile.password.update'), [
                'current_password' => 'password-lama',
                'password' => 'password-baru',
                'password_confirmation' => 'tidak-sama',
            ])
            ->assertSessionHasErrors([
                'password_confirmation' => 'Konfirmasi password baru tidak sama.',
            ]);

        $this->get(route('profile.edit'))
            ->assertOk()
            ->assertSee('Konfirmasi password baru tidak sama.');

        $this->assertSame(true, Hash::check('password-lama', $user->fresh()->password));
    }

    public function test_unauthenticated_users_are_redirected_from_profile_and_password_update(): void
    {
        $this->get(route('profile.edit'))
            ->assertRedirect(route('login'));

        $this->put(route('profile.password.update'), [
            'current_password' => 'password-lama',
            'password' => 'password-baru',
            'password_confirmation' => 'password-baru',
        ])->assertRedirect(route('login'));
    }

    public function test_password_must_meet_the_minimum_length(): void
    {
        $user = $this->createUser('admin');
        $this->withoutVite();

        $this->actingAs($user)
            ->put(route('profile.password.update'), [
                'current_password' => 'password-lama',
                'password' => 'short',
                'password_confirmation' => 'short',
            ])
            ->assertSessionHasErrors([
                'password' => 'Password baru minimal 6 karakter.',
            ]);

        $this->get(route('profile.edit'))
            ->assertOk()
            ->assertSee('Password baru minimal 6 karakter.');

        $this->assertSame(true, Hash::check('password-lama', $user->fresh()->password));
    }
}
