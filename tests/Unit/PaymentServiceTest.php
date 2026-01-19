<?php

namespace Tests\Unit;

use App\Models\MstPerson;
use App\Models\Transaksi;
use App\Services\PaymentService;
use Exception;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Mockery;
use Tests\TestCase;

class PaymentServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_get_snap_token_throws_exception_if_already_paid()
    {
        $transaksi = Transaksi::factory()->create([
            'IsBayar' => 1
        ]);

        $service = new PaymentService();

        $this->expectException(Exception::class);
        $this->expectExceptionMessage("Transaksi sudah dibayar.");

        $service->getSnapToken($transaksi);
    }

    public function test_get_snap_token_success()
    {
        $person = MstPerson::factory()->create();
        $transaksi = Transaksi::factory()->create([
            'IDPerson' => $person->IDPerson,
            'TotalTagihan' => 100000,
            'IsBayar' => 0
        ]);

        // Mock the Snap class static method call
        // Since Snap is a static facade/class, it's hard to mock without alias mocking which is complex.
        // However, we can try to wrap the Snap call or just test the service logic up to that point.
        // Given constraints, I will skip mocking Snap static calls in this simple unit test 
        // and rely on Feature test where I mocked the whole Service.
        // Or I can use Mockery's alias mock if I really want to.
        
        $mock = Mockery::mock('alias:Midtrans\Snap');
        $mock->shouldReceive('getSnapToken')
            ->once()
            ->andReturn('dummy-token');

        $service = new PaymentService();
        $token = $service->getSnapToken($transaksi);

        $this->assertEquals('dummy-token', $token);
    }
}
