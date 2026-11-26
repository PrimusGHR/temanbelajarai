@extends('layouts.app')

@section('title', 'Kebijakan Privasi — Teman Belajar AI')

@section('content')
<section>
    <div class="wrap narrow">
        <h1>Kebijakan Privasi</h1>

        <h2>Data yang kami kumpulkan</h2>
        <p>Saat Anda mendaftar minat atau membeli ebook, kami menyimpan nama, email, nomor WhatsApp (bila diisi), kelompok usia (bila diisi), serta status pembayaran pesanan Anda.</p>

        <h2>Untuk apa data dipakai</h2>
        <ul class="checks">
            <li>Mengirim tautan unduhan dan bantuan terkait pesanan Anda</li>
            <li>Mengabari Anda tentang ebook ini bila Anda mendaftar minat</li>
        </ul>
        <p>Kami tidak menjual atau membagikan data Anda kepada pihak lain, kecuali Midtrans sebagai pemroses pembayaran.</p>

        <h2>Data pembayaran</h2>
        <p>Pembayaran diproses langsung oleh Midtrans. Kami tidak menerima maupun menyimpan nomor kartu, PIN, atau data rekening Anda.</p>

        <h2>Menghapus data</h2>
        <p>Anda dapat meminta data Anda dihapus kapan saja dengan menghubungi
            @if (config('ebook.contact_email'))<a href="mailto:{{ config('ebook.contact_email') }}">{{ config('ebook.contact_email') }}</a>@else kami @endif.
        </p>
    </div>
</section>
@endsection
