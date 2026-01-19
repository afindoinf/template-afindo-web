<?php

namespace App\Services;

use App\Models\Transaksi;
use Exception;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Notification;

class PaymentService
{
    public function __construct()
    {
        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production');
        Config::$isSanitized = config('midtrans.is_sanitized');
        Config::$is3ds = config('midtrans.is_3ds');
    }

    public function getSnapToken(Transaksi $transaksi)
    {
        // Prevent duplicate payment if already paid
        if ($transaksi->IsBayar) {
            throw new Exception("Transaksi sudah dibayar.");
        }

        $params = [
            'transaction_details' => [
                'order_id' => $transaksi->NoTrans . '-' . time(), // Unique ID required by Midtrans
                'gross_amount' => (int) $transaksi->TotalTagihan,
            ],
            'customer_details' => [
                'first_name' => $transaksi->mstPerson->NamaPerson ?? 'Guest',
                'email' => $transaksi->mstPerson->Email ?? 'guest@example.com',
                'phone' => $transaksi->mstPerson->KontakPerson ?? '08123456789',
            ],
        ];

        try {
            $snapToken = Snap::getSnapToken($params);
            return $snapToken;
        } catch (Exception $e) {
            throw new Exception("Gagal mendapatkan Snap Token: " . $e->getMessage());
        }
    }

    public function handleNotification()
    {
        $notif = new Notification();

        $transaction = $notif->transaction_status;
        $type = $notif->payment_type;
        $order_id = $notif->order_id;
        $fraud = $notif->fraud_status;

        // Extract NoTrans from order_id (format: NoTrans-Timestamp)
        $orderIdParts = explode('-', $order_id);
        // Assuming NoTrans doesn't contain hyphens, or we take everything before the last hyphen
        array_pop($orderIdParts); 
        $noTrans = implode('-', $orderIdParts);

        $transaksi = Transaksi::where('NoTrans', $noTrans)->first();

        if (!$transaksi) {
            throw new Exception("Transaksi tidak ditemukan: " . $noTrans);
        }

        if ($transaction == 'capture') {
            if ($type == 'credit_card') {
                if ($fraud == 'challenge') {
                    $transaksi->StatusTrans = 'CHALLENGE';
                } else {
                    $transaksi->StatusTrans = 'PAID';
                    $transaksi->IsBayar = 1;
                }
            }
        } else if ($transaction == 'settlement') {
            $transaksi->StatusTrans = 'PAID';
            $transaksi->IsBayar = 1;
        } else if ($transaction == 'pending') {
            $transaksi->StatusTrans = 'PENDING';
        } else if ($transaction == 'deny') {
            $transaksi->StatusTrans = 'DENIED';
        } else if ($transaction == 'expire') {
            $transaksi->StatusTrans = 'EXPIRED';
        } else if ($transaction == 'cancel') {
            $transaksi->StatusTrans = 'CANCELLED';
        }

        $transaksi->save();

        return [
            'status' => true,
            'message' => 'Notification handled',
            'data' => $transaksi
        ];
    }
}
