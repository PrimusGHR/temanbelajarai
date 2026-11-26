@extends('layouts.app')

@section('title', 'Syarat & Ketentuan — Teman Belajar AI')

@section('content')
<section>
    <div class="wrap narrow">
        <h1>Syarat &amp; Ketentuan</h1>
        <p class="hint">Berlaku sejak {{ \Illuminate\Support\Carbon::parse('2026-11-25')->translatedFormat('j F Y') }}</p>

        <h2>1. Produk</h2>
        <p>Teman Belajar AI menjual produk digital berupa ebook berjudul <em>{{ config('ebook.title') }}</em> dalam format PDF, seharga {{ \App\Support\Ebook::rupiah(config('ebook.price')) }}. Tidak ada barang fisik yang dikirim.</p>

        <h2>2. Pembayaran</h2>
        <p>Pembayaran diproses oleh Midtrans melalui QRIS, virtual account bank, atau e-wallet yang tersedia di halaman pembayaran. Kami tidak menyimpan data kartu atau rekening Anda.</p>

        <h2>3. Pengiriman produk</h2>
        <p>Setelah pembayaran terkonfirmasi, tautan unduhan langsung muncul di halaman pesanan dan dikirim ke email yang Anda isi. Tautan dapat dipakai hingga {{ config('ebook.download_limit') }} kali.</p>

        <h2>4. Pengembalian dana</h2>
        <p>Karena produk berupa file digital yang langsung dapat diunduh, pembayaran yang sudah berhasil pada dasarnya tidak dapat dikembalikan. Pengecualian: bila Anda sudah membayar tetapi tidak dapat mengunduh ebook dan kami tidak dapat membantu menyelesaikannya dalam 3 hari kerja, atau terjadi pembayaran ganda untuk pesanan yang sama, dana akan dikembalikan penuh. Ajukan melalui kontak di bawah dengan menyebut nomor pesanan.</p>

        <h2>5. Hak cipta dan penggunaan</h2>
        <p>Ebook hanya untuk penggunaan pribadi pembeli. Dilarang menjual ulang, membagikan, atau menyebarkan file ebook tanpa izin tertulis.</p>

        <h2>6. Batasan</h2>
        <p>Ebook berisi panduan umum memakai aplikasi AI. Kami tidak menjanjikan penghasilan atau hasil tertentu. Informasi tentang kesehatan, keuangan, atau hukum di dalamnya bukan pengganti nasihat tenaga ahli.</p>

        <h2>7. Kontak</h2>
        <p>
            @if (config('ebook.contact_email'))Email: <a href="mailto:{{ config('ebook.contact_email') }}">{{ config('ebook.contact_email') }}</a><br>@endif
            @if ($wa = \App\Support\Ebook::waNumber(config('ebook.contact_whatsapp')))WhatsApp: <a href="https://wa.me/{{ $wa }}">{{ config('ebook.contact_whatsapp') }}</a>@endif
        </p>
    </div>
</section>
@endsection
