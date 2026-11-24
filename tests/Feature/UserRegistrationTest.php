<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class UserRegistrationTest extends TestCase
{
    public function test_registration_page_is_accessible()
    {
        $response = $this->get('/register');
        $response->assertStatus(200);
        $response->assertSee('Daftar Akun Baru');
        $response->assertSee('Registrasi Kontributor');
    }

    public function test_user_can_register_with_mandatory_fields_only()
    {
        $email = 'reporter_' . time() . '@example.com';

        $response = $this->post('/register', [
            'name' => 'Wartawan Baru',
            'email' => $email,
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect('/my-articles');
        $this->assertAuthenticated();

        $user = User::where('email', $email)->first();
        $this->assertNotNull($user);
        $this->assertEquals('member', $user->role);
        $this->assertEquals('Wartawan Baru', $user->name);

        // Check fallback profile creation
        $this->assertNotNull($user->profile);
        $this->assertEquals(25, $user->profile->age);
        $this->assertEquals('Indonesia', $user->profile->address);
        $this->assertEquals('Kontributor pembaca portal berita.', $user->profile->bio);

        // Clean up
        $user->profile()->delete();
        $user->delete();
    }

    public function test_user_can_register_with_optional_profile_fields()
    {
        $email = 'penulis_' . time() . '@example.com';

        $response = $this->post('/register', [
            'name' => 'Dewi Sartika',
            'email' => $email,
            'password' => 'secret1234',
            'password_confirmation' => 'secret1234',
            'age' => 28,
            'address' => 'Bandung, Jawa Barat',
            'bio' => 'Penulis lepas dan kurator sastra.',
        ]);

        $response->assertRedirect('/my-articles');
        $this->assertAuthenticated();

        $user = User::where('email', $email)->first();
        $this->assertNotNull($user);
        $this->assertEquals(28, $user->profile->age);
        $this->assertEquals('Bandung, Jawa Barat', $user->profile->address);
        $this->assertEquals('Penulis lepas dan kurator sastra.', $user->profile->bio);

        // Clean up
        $user->profile()->delete();
        $user->delete();
    }

    public function test_registration_validation_fails_when_password_mismatches()
    {
        $response = $this->post('/register', [
            'name' => 'User Gagal',
            'email' => 'gagal_' . time() . '@example.com',
            'password' => 'password123',
            'password_confirmation' => 'different_pass',
        ]);

        $response->assertSessionHasErrors(['password']);
        $this->assertGuest();
    }
}
