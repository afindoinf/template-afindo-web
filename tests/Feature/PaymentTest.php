<?php

namespace Tests\Feature;

use App\Models\AksesLevel;
use App\Models\MstPerson;
use App\Models\Transaksi;
use App\Models\User;
use App\Services\PaymentService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Hash;
use Mockery;
use Tests\TestCase;

class PaymentTest extends TestCase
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
    }

    public function test_access_payment_page()
    {
        $user = User::factory()->create([
            'KodeLevel' => '1',
            'IsAktif' => 1
        ]);
        
        $person = MstPerson::factory()->create();
        
        $transaksi = Transaksi::factory()->create([
            'NoTrans' => 'TRX-TEST-001',
            'IDPerson' => $person->IDPerson,
            'TotalTagihan' => 100000,
            'IsBayar' => 0
        ]);

        // Mock PaymentService
        $this->mock(PaymentService::class, function ($mock) {
            $mock->shouldReceive('getSnapToken')->andReturn('dummy-snap-token');
        });

        $response = $this->actingAs($user)
            ->get(route('payment.pay', ['noTrans' => $transaksi->NoTrans]));

        $response->assertStatus(200);
        $response->assertViewIs('payment.pay');
        $response->assertViewHas('snapToken', 'dummy-snap-token');
    }

    public function test_payment_notification_handler()
    {
        $transaksi = Transaksi::factory()->create([
            'NoTrans' => 'TRX-TEST-002',
            'TotalTagihan' => 50000,
            'IsBayar' => 0,
            'StatusTrans' => 'PENDING'
        ]);

        // Mock PaymentService to avoid real Midtrans calls/verification
        // However, the controller calls handleNotification which instantiates Notification class internally.
        // We need to mock the Notification class or the Service.
        // Since we are testing the endpoint, we can mock the Service.
        
        $this->mock(PaymentService::class, function ($mock) use ($transaksi) {
            $mock->shouldReceive('handleNotification')->andReturn([
                'status' => true,
                'message' => 'Notification handled',
                'data' => $transaksi
            ]);
        });

        $response = $this->postJson(route('payment.notification'), [
            'order_id' => 'TRX-TEST-002-' . time(),
            'transaction_status' => 'settlement',
            'payment_type' => 'credit_card'
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'status' => true,
                'message' => 'Notification handled'
            ]);
    }
}
