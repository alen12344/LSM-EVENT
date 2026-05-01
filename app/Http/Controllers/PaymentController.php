<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Registration;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    public function webhook(Request $request)
    {
        $payload = $request->getContent();
        $notification = json_decode($payload);

        $validSignatureKey = hash("sha512", $notification->order_id . $notification->status_code . $notification->gross_amount . config('midtrans.server_key'));

        if ($notification->signature_key != $validSignatureKey) {
            return response(['message' => 'Invalid signature'], 403);
        }

        $registration = Registration::where('registration_number', $notification->order_id)->first();

        if (!$registration) {
            return response(['message' => 'Order not found'], 404);
        }

        if ($notification->transaction_status == 'capture' || $notification->transaction_status == 'settlement') {
            $registration->update(['status' => 'success']);
        } elseif ($notification->transaction_status == 'cancel' || $notification->transaction_status == 'deny' || $notification->transaction_status == 'expire') {
            $registration->update(['status' => 'failed']);
        } elseif ($notification->transaction_status == 'pending') {
            $registration->update(['status' => 'pending']);
        }

        return response(['message' => 'success']);
    }
}
