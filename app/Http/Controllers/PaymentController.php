<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Services\PaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    protected $paymentService;

    public function __construct(PaymentService $paymentService)
    {
        $this->paymentService = $paymentService;
    }

    public function pay($noTrans)
    {
        $transaksi = Transaksi::with('mstPerson')->find($noTrans);

        if (!$transaksi) {
            return redirect()->back()->with('error', 'Transaksi tidak ditemukan.');
        }

        try {
            $snapToken = $this->paymentService->getSnapToken($transaksi);
            return view('payment.pay', compact('snapToken', 'transaksi'));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function notification(Request $request)
    {
        try {
            $result = $this->paymentService->handleNotification();
            return response()->json($result);
        } catch (\Exception $e) {
            Log::error('Payment Notification Error: ' . $e->getMessage());
            return response()->json(['message' => $e->getMessage()], 500);
        }
    }
}
