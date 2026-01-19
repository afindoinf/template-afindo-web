<?php

namespace Tests\Feature;

use App\Models\AksesLevel;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        // Create a default role
        AksesLevel::create([
            'KodeLevel' => '1',
            'NamaLevel' => 'Administrator',
            'IsAktif' => 1
        ]);
        AksesLevel::create([
            'KodeLevel' => '3',
            'NamaLevel' => 'Supervisor',
            'IsAktif' => 1
        ]);
    }

    public function test_login_page_is_accessible()
    {
        $response = $this->get(route('login'));
        $response->assertStatus(200);
    }

    public function test_user_can_login_with_valid_credentials()
    {
        $user = User::factory()->create([
            'UserName' => 'testuser',
            'Password' => Hash::make('password123'),
            'KodeLevel' => '1',
            'IsAktif' => 1
        ]);

        $response = $this->post(route('proses_login'), [
            'UserName' => 'testuser',
            'password' => 'password123',
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => 'Login successful',
            ]);

        $this->assertAuthenticatedAs($user);
    }

    public function test_user_cannot_login_with_invalid_credentials()
    {
        $user = User::factory()->create([
            'UserName' => 'testuser',
            'Password' => Hash::make('password123'),
            'KodeLevel' => '1',
            'IsAktif' => 1
        ]);

        $response = $this->post(route('proses_login'), [
            'UserName' => 'testuser',
            'password' => 'wrongpassword',
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => false,
            ]);

        $this->assertGuest();
    }

    public function test_inactive_user_cannot_login()
    {
        $user = User::factory()->create([
            'UserName' => 'inactiveuser',
            'Password' => Hash::make('password123'),
            'KodeLevel' => '1',
            'IsAktif' => 0
        ]);

        $response = $this->post(route('proses_login'), [
            'UserName' => 'inactiveuser',
            'password' => 'password123',
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => false,
                'message' => 'Akun yang kamu gunakan sudah Tidak Aktif !',
            ]);

        $this->assertGuest();
    }
}
