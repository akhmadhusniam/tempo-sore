<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use App\Notifications\OrderPaid;
use App\Services\Midtrans;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class MidtransWebhookController extends Controller
{
    public function __invoke(Request $request, Midtrans $midtrans): Response
    {
        $validator = Validator::make($request->all(), [
            'order_id' => ['required', 'string'],
            'status_code' => ['required', 'string'],
            'gross_amount' => ['required', 'string', 'numeric'],
            'signature_key' => ['required', 'string'],
            'transaction_status' => ['required', 'string', 'max:255'],
            'transaction_id' => ['nullable', 'string', 'max:255'],
            'payment_type' => ['nullable', 'string', 'max:255'],
            'fraud_status' => ['nullable', 'string'],
        ]);
        abort_if($validator->fails(), 422);
        $data = $validator->validated();
        abort_unless($midtrans->validSignature($data), 403);

        // Pesanan yang uangnya baru masuk atau baru dikembalikan.
        $changed = DB::transaction(function () use ($data) {
            $order = Order::where('order_number', $data['order_id'])->lockForUpdate()->firstOrFail();

            if ((float) $data['gross_amount'] !== (float) $order->total) {
                Log::error('Nominal webhook Midtrans tidak cocok.', ['order' => $order->order_number, 'gross_amount' => $data['gross_amount']]);
                abort(422);
            }

            $status = $data['transaction_status'];

            // Kartu yang ditandai mencurigakan belum boleh dianggap dibayar.
            if ($status === 'capture' && ($data['fraud_status'] ?? null) !== 'accept') {
                $status = 'challenge';
            }

            $payment = $order->payment()->lockForUpdate()->first();
            $received = in_array($payment?->status, Payment::RECEIVED);
            $early = ['pending', 'challenge', 'deny', 'expire', 'failure'];

            // Webhook bisa datang tidak berurutan: status awal tidak boleh menimpa pembayaran yang sudah diterima.
            if ($received && in_array($status, $early)) {
                return null;
            }

            // Dana yang sudah dikembalikan tidak boleh tampak diterima lagi.
            if ($payment?->status === 'refund' && in_array($status, [...$early, ...Payment::RECEIVED])) {
                return null;
            }

            $owed = $order->needsRefund();
            $order->payment()->updateOrCreate([], [
                'transaction_id' => $data['transaction_id'] ?? null,
                'payment_type' => $data['payment_type'] ?? null,
                'status' => $status,
                'gross_amount' => $order->total,
            ]);

            if (in_array($status, Payment::RECEIVED)) {
                $paid = $order->transition('pending_payment', 'paid', ['paid_at' => now()]);

                return $paid || (! $received && $order->needsRefund()) ? $order : null;
            }

            if ($status === 'refund') {
                return $owed ? $order->load('payment') : null;
            }

            match ($status) {
                'expire' => $order->release('expired'),
                'cancel' => $order->release('cancelled'),
                default => null,
            };

            return null;
        }, 3);

        $changed?->notifyBuyer();

        if ($changed && $changed->payment->status !== 'refund') {
            User::notifyAdmins(new OrderPaid($changed));
        }

        return response()->noContent(200);
    }
}
