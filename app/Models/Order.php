<?php

namespace App\Models;

use App\Mail\EbookPurchased;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class Order extends Model
{
    protected $fillable = [
        'code', 'name', 'email', 'whatsapp', 'amount', 'status',
        'snap_token', 'payment_url', 'payment_type', 'midtrans_transaction_id',
    ];

    protected function casts(): array
    {
        return [
            'paid_at' => 'datetime',
            'mail_sent_at' => 'datetime',
        ];
    }

    public static function newCode(): string
    {
        do {
            $code = 'TBA-'.now()->format('ymd').'-'.Str::upper(Str::random(6));
        } while (static::where('code', $code)->exists());

        return $code;
    }

    public function getRouteKeyName(): string
    {
        return 'code';
    }

    public function isPaid(): bool
    {
        return $this->status === 'paid';
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'paid' => 'Lunas',
            'pending' => 'Menunggu pembayaran',
            'expired' => 'Kedaluwarsa',
            'failed' => 'Gagal / dibatalkan',
            default => ucfirst($this->status),
        };
    }

    public function downloadsLeft(): int
    {
        return max(0, config('ebook.download_limit') - $this->download_count);
    }

    /**
     * Tandai lunas, buat token unduhan, dan kirim email (sekali saja).
     */
    public function markPaid(?string $paymentType = null, ?string $transactionId = null): void
    {
        if (! $this->isPaid()) {
            $this->status = 'paid';
            $this->paid_at = now();
        }

        $this->payment_type = $paymentType ?? $this->payment_type;
        $this->midtrans_transaction_id = $transactionId ?? $this->midtrans_transaction_id;
        $this->download_token ??= Str::random(48);
        $this->save();

        if ($this->mail_sent_at === null) {
            try {
                Mail::to($this->email)->send(new EbookPurchased($this));
                $this->forceFill(['mail_sent_at' => now()])->save();
            } catch (\Throwable $e) {
                // Pembayaran tetap tercatat lunas; email bisa dikirim ulang dari admin.
                Log::error('Gagal mengirim email ebook', ['order' => $this->code, 'error' => $e->getMessage()]);
            }
        }
    }
}
