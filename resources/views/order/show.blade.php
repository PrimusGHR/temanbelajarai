@extends('layouts.app')

@section('title', 'Pesanan '.$order->code.' — Teman Belajar AI')

@push('head')
    <meta name="robots" content="noindex">
    @if ($order->status === 'pending')
        {{-- Muat ulang otomatis sambil menunggu konfirmasi pembayaran --}}
        <meta http-equiv="refresh" content="15">
    @endif
@endpush

@section('content')
<section>
    <div class="wrap narrow">
        <div class="form-card">
            <p class="hint">Nomor pesanan: <strong>{{ $order->code }}</strong></p>
            <p><span class="status status-{{ $order->status }}">{{ $order->statusLabel() }}</span></p>

            @if (session('error'))
                <div class="alert alert-err">{{ session('error') }}</div>
            @endif

            @if ($order->isPaid())
                <h1>Terima kasih, {{ $order->name }}!</h1>
                <p>Pembayaran Anda sudah kami terima. Silakan unduh ebook Anda di bawah ini. Tautan yang sama juga dikirim ke <strong>{{ $order->email }}</strong>.</p>
                @if ($order->downloadsLeft() > 0)
                    <a class="btn" href="{{ route('order.download', $order->download_token) }}">Unduh ebook (PDF)</a>
                    <p class="hint" style="margin-top:12px">Sisa unduhan: {{ $order->downloadsLeft() }} kali. Simpan file di HP Anda supaya bisa dibaca kapan saja.</p>
                @endif
                <p class="hint">Simpan halaman ini. Bila email tidak masuk, periksa folder Spam atau Promosi.</p>
            @elseif ($order->status === 'pending')
                <h1>Menunggu pembayaran</h1>
                <p>Halaman ini akan diperbarui otomatis setelah pembayaran Anda dikonfirmasi. Biasanya hanya beberapa detik setelah membayar.</p>
                @if ($order->payment_url)
                    <a class="btn btn-teal" href="{{ $order->payment_url }}">Lanjutkan pembayaran</a>
                @endif
            @else
                <h1>Pembayaran belum berhasil</h1>
                <p>Pesanan ini {{ strtolower($order->statusLabel()) }}. Tidak ada uang yang ditagih untuk pesanan ini. Silakan buat pesanan baru.</p>
                <a class="btn" href="{{ route('home') }}#beli">Coba lagi</a>
            @endif

            @if (config('ebook.contact_email'))
                <p class="hint" style="margin-top:24px">Butuh bantuan? Kirim email ke <a href="mailto:{{ config('ebook.contact_email') }}">{{ config('ebook.contact_email') }}</a> dengan menyebut nomor pesanan Anda.</p>
            @endif
        </div>
    </div>
</section>
@endsection
