<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\Http;
use RuntimeException;

/**
 * Integrasi Midtrans Snap tanpa paket tambahan (pakai HTTP client Laravel).
 * Dokumentasi: https://docs.midtrans.com/reference/snap-api
 */
class Midtrans
{
    protected string $serverKey;

    protected bool $production;

    public function __construct()
    {
        $this->serverKey = (string) config('ebook.midtrans.server_key');
        $this->production = (bool) config('ebook.midtrans.is_production');
    }

    protected function snapUrl(): string
    {
        return $this->production
            ? 'https://app.midtrans.com/snap/v1/transactions'
            : 'https://app.sandbox.midtrans.com/snap/v1/transactions';
    }

    protected function apiBase(): string
    {
        return $this->production
            ? 'https://api.midtrans.com/v2'
            : 'https://api.sandbox.midtrans.com/v2';
    }

    /** Buat transaksi Snap; mengembalikan ['token' => ..., 'redirect_url' => ...]. */
    public function createTransaction(Order $order): array
    {
        $payload = [
            'transaction_details' => [
                'order_id' => $order->code,
                'gross_amount' => $order->amount,
            ],
            'item_details' => [[
                'id' => 'EBOOK-AI-50',
                'price' => $order->amount,
                'quantity' => 1,
                'name' => mb_substr('Ebook: '.config('ebook.title'), 0, 50),
            ]],
            'customer_details' => array_filter([
                'first_name' => $order->name,
                'email' => $order->email,
                'phone' => $order->whatsapp,
            ]),
            'callbacks' => [
                'finish' => route('midtrans.finish'),
            ],
        ];

        $response = Http::withBasicAuth($this->serverKey, '')
            ->acceptJson()
            ->timeout(20)
            ->post($this->snapUrl(), $payload);

        if (! $response->successful() || ! $response->json('redirect_url')) {
            throw new RuntimeException('Midtrans menolak transaksi: '.$response->body());
        }

        return [
            'token' => $response->json('token'),
            'redirect_url' => $response->json('redirect_url'),
        ];
    }

    /** Cek status langsung ke Midtrans (sumber kebenaran). */
    public function status(string $orderCode): ?array
    {
        $response = Http::withBasicAuth($this->serverKey, '')
            ->acceptJson()
            ->timeout(20)
            ->get($this->apiBase().'/'.urlencode($orderCode).'/status');

        return $response->successful() ? $response->json() : null;
    }

    public function validSignature(array $data): bool
    {
        $expected = hash('sha512',
            ($data['order_id'] ?? '').($data['status_code'] ?? '').($data['gross_amount'] ?? '').$this->serverKey
        );

        return hash_equals($expected, (string) ($data['signature_key'] ?? ''));
    }

    /** Terapkan status dari Midtrans ke pesanan. */
    public function apply(Order $order, array $data): Order
    {
        if (($data['order_id'] ?? null) !== $order->code) {
            return $order;
        }

        // Pastikan nominal sesuai harga pesanan.
        if ((int) round((float) ($data['gross_amount'] ?? 0)) !== (int) $order->amount) {
            return $order;
        }

        $status = $data['transaction_status'] ?? null;
        $fraud = $data['fraud_status'] ?? null;

        if ($status === 'settlement' || ($status === 'capture' && $fraud === 'accept')) {
            $order->markPaid($data['payment_type'] ?? null, $data['transaction_id'] ?? null);
        } elseif (! $order->isPaid()) {
            $newStatus = match ($status) {
                'expire' => 'expired',
                'deny', 'cancel', 'failure' => 'failed',
                default => 'pending',
            };
            $order->update([
                'status' => $newStatus,
                'payment_type' => $data['payment_type'] ?? $order->payment_type,
            ]);
        }

        return $order->refresh();
    }

    /** Ambil status terbaru dari Midtrans lalu terapkan. */
    public function refresh(Order $order): Order
    {
        if ($order->isPaid()) {
            return $order;
        }
        $data = $this->status($order->code);

        return $data ? $this->apply($order, $data) : $order;
    }
}
