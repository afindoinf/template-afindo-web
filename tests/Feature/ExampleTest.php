<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        \App\Models\AksesLevel::create([
            'KodeLevel' => '1',
            'NamaLevel' => 'Administrator',
            'IsAktif' => 1
        ]);

        $user = User::factory()->create(['KodeLevel' => '1']);

        // Mock session data for menu rendering
        $mockFitur = collect([
            (object) [
                'KelompokFitur' => 'Main',
                'NamaFitur' => 'Dashboard',
                'Icon' => 'bx-home',
                'Slug' => '/',
                'Url' => 'HomeController',
                'Method' => 'get',
                'ViewData' => 1,
                'AddData' => 1,
                'EditData' => 1,
                'DeleteData' => 1,
                'PrintData' => 1,
            ]
        ]);

        session()->put('akses_user', $mockFitur);
        session()->put('user', $user);

        $response = $this->actingAs($user)->get('/');

        $response->assertStatus(200);
    }
}
