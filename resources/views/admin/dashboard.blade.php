@extends('admin.layout')

@section('title', 'Admin — Teman Belajar AI')

@section('admin')
    <h1>Ringkasan</h1>
    <div class="stats">
        <div class="stat"><b>{{ $leadCount }}</b>Pendaftar minat<br><span class="hint">{{ $leadsToday }} hari ini</span></div>
        <div class="stat"><b>{{ $paidCount }}</b>Ebook terjual</div>
        <div class="stat"><b>{{ \App\Support\Ebook::rupiah((int) $revenue) }}</b>Total penjualan</div>
        <div class="stat"><b>{{ $pendingCount }}</b>Menunggu pembayaran</div>
    </div>

    <h2>Kesiapan berjualan</h2>
    <ul class="readiness" style="margin-bottom:28px">
        @foreach ($checks as $label => $ok)
            <li class="{{ $ok ? 'ready-yes' : 'ready-no' }}">{{ $label }}: <strong>{{ $ok ? 'Sudah' : 'Belum' }}</strong></li>
        @endforeach
    </ul>

    <h2>Pendaftar minat terbaru</h2>
    <div class="table-box" style="margin-bottom:12px">
        <table>
            <thead><tr><th>Tanggal</th><th>Nama</th><th>WhatsApp</th><th>Email</th></tr></thead>
            <tbody>
            @forelse ($latestLeads as $l)
                <tr><td>{{ $l->created_at->format('d/m/Y H:i') }}</td><td>{{ $l->name }}</td><td>{{ $l->whatsapp }}</td><td>{{ $l->email }}</td></tr>
            @empty
                <tr><td colspan="4">Belum ada pendaftar.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <p style="margin-bottom:28px"><a href="{{ route('admin.leads') }}">Lihat semua pendaftar &rarr;</a></p>

    <h2>Pesanan terbaru</h2>
    @include('admin.partials.orders-table', ['orders' => $latestOrders])
@endsection
