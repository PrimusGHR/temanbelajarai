<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\Midtrans;
use App\Support\Ebook;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class OrderController extends Controller
{
    public function store(Request $request, Midtrans $midtrans)
    {
        abort_unless(Ebook::canSell(), 404);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'whatsapp' => ['nullable', 'string', 'max:30'],
            'agree' => ['accepted'],
            'website' => ['prohibited'],
        ], [
            'agree.accepted' => 'Centang persetujuan Syarat & Ketentuan terlebih dahulu.',
        ]);

        $order = Order::create([
            'code' => Order::newCode(),
            'name' => $data['name'],
            'email' => $data['email'],
            'whatsapp' => $data['whatsapp'] ?? null,
            'amount' => config('ebook.price'),
            'status' => 'pending',
        ]);

        try {
            $snap = $midtrans->createTransaction($order);
        } catch (\Throwable $e) {
            Log::error('Midtrans gagal', ['order' => $order->code, 'error' => $e->getMessage()]);
            $order->update(['status' => 'failed']);

            return back()->withInput()->withErrors([
                'payment' => 'Maaf, halaman pembayaran sedang bermasalah. Silakan coba lagi beberapa saat lagi.',
            ]);
        }

        $order->update(['snap_token' => $snap['token'], 'payment_url' => $snap['redirect_url']]);

        return redirect()->away($snap['redirect_url']);
    }

    public function show(Order $order, Midtrans $midtrans)
    {
        // Bila notifikasi Midtrans belum masuk, cek langsung statusnya.
        if ($order->status === 'pending' && Ebook::paymentConfigured()) {
            $order = $midtrans->refresh($order);
        }

        return view('order.show', ['order' => $order]);
    }

    public function download(string $token)
    {
        $order = Order::where('download_token', $token)->firstOrFail();

        abort_unless($order->isPaid(), 403);
        abort_unless(Ebook::fileExists(), 404, 'File ebook belum tersedia. Silakan hubungi kami.');

        if ($order->downloadsLeft() <= 0) {
            return redirect()->route('order.show', $order)
                ->with('error', 'Batas unduhan sudah habis. Hubungi kami bila Anda membutuhkan bantuan.');
        }

        $order->increment('download_count');

        return response()->download(
            storage_path('app/private/'.config('ebook.file')),
            config('ebook.download_name'),
            ['Content-Type' => 'application/pdf']
        );
    }
}
