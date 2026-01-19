<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class RolePermissionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Define a restricted route for testing
        Route::middleware(['web', 'auth', 'cek.akses.user'])
            ->get('/restricted-feature', function () {
                return 'Access Granted';
            });
    }

    public function test_user_with_permission_can_access_restricted_route()
    {
        \App\Models\AksesLevel::create([
            'KodeLevel' => '1',
            'NamaLevel' => 'Administrator',
            'IsAktif' => 1
        ]);

        $user = User::factory()->create(['KodeLevel' => '1']);

        // Mock session data WITH permission
        $mockFitur = collect([
            (object) [
                'Slug' => 'restricted-feature',
                'NamaFitur' => 'Restricted Feature',
                // other fields needed by view if rendered, but here we just return string
            ]
        ]);
        
        session()->put('akses_user', $mockFitur);
        session()->put('user', $user);

        $response = $this->actingAs($user)->get('/restricted-feature');

        $response->assertStatus(200);
        $response->assertSee('Access Granted');
    }

    public function test_user_without_permission_cannot_access_restricted_route()
    {
        \App\Models\AksesLevel::create([
            'KodeLevel' => '2',
            'NamaLevel' => 'Staff',
            'IsAktif' => 1
        ]);

        $user = User::factory()->create(['KodeLevel' => '2']);

        // Mock session data WITHOUT permission
        $mockFitur = collect([
            (object) [
                'Slug' => 'other-feature', // Different slug
                'NamaFitur' => 'Other Feature',
            ]
        ]);
        
        session()->put('akses_user', $mockFitur);
        session()->put('user', $user);

        $response = $this->actingAs($user)->get('/restricted-feature');

        $response->assertStatus(403);
    }
    
    public function test_user_without_session_cannot_access_restricted_route()
    {
        \App\Models\AksesLevel::create([
            'KodeLevel' => '1',
            'NamaLevel' => 'Administrator',
            'IsAktif' => 1
        ]);

        $user = User::factory()->create(['KodeLevel' => '1']);

        // Do NOT set session
        // session()->put('akses_user', ...);
        session()->put('user', $user);

        $response = $this->actingAs($user)->get('/restricted-feature');

        $response->assertStatus(403);
    }
}
