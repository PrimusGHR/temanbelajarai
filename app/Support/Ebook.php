<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;

class Ebook
{
    public static function fileExists(): bool
    {
        return Storage::disk('local')->exists(config('ebook.file'));
    }

    public static function paymentConfigured(): bool
    {
        return filled(config('ebook.midtrans.server_key'));
    }

    /** Tombol beli hanya muncul bila dijual, file PDF ada, dan Midtrans sudah diatur. */
    public static function canSell(): bool
    {
        return config('ebook.on_sale') && static::fileExists() && static::paymentConfigured();
    }

    public static function rupiah(int $amount): string
    {
        return 'Rp'.number_format($amount, 0, ',', '.');
    }

    /** Ubah 0812... / 62812... / +62812... menjadi 62812... untuk tautan wa.me */
    public static function waNumber(?string $number): ?string
    {
        if (blank($number)) {
            return null;
        }
        $digits = preg_replace('/\D+/', '', $number);

        return str_starts_with($digits, '0') ? '62'.substr($digits, 1) : $digits;
    }
}
