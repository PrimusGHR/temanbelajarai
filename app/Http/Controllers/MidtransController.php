<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\Midtrans;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class MidtransController extends Controller
{
    /**
     * Payment Notification URL — isi di dashboard Midtrans:
     * https://temanbelajarai.online/midtrans/notification
     */
    public function notification(Request $request, Midtrans $midtrans)
    {
        $data = $request->all();

        if (! $midtrans->validSignature($data)) {
            Log::warning('Notifikasi Midtrans dengan signature salah', ['order_id' => $data['order_id'] ?? null]);

            return response()->json(['message' => 'invalid signature'], 403);
        }

        $order = Order::where('code', $data['order_id'] ?? '')->first();
        if (! $order) {
            // Midtrans mengirim notifikasi uji dari dashboard dengan order_id acak.
            return response()->json(['message' => 'ok']);
        }

        // Ambil status resmi langsung dari Midtrans, bukan hanya dari isi notifikasi.
        $status = $midtrans->status($order->code) ?? $data;
        $midtrans->apply($order, $status);

        return response()->json(['message' => 'ok']);
    }

    /** Midtrans mengarahkan pembeli kembali ke sini setelah membayar. */
    public function finish(Request $request)
    {
        $order = Order::where('code', (string) $request->query('order_id'))->firstOrFail();

        return redirect()->route('order.show', $order);
    }
}
