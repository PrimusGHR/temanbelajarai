@extends('admin.layout')

@section('title', 'Pesanan — Admin')

@section('admin')
    <h1>Pesanan</h1>
    <p class="admin-nav">
        Saring:
        <a href="{{ route('admin.orders') }}">Semua</a>
        <a href="{{ route('admin.orders', ['status' => 'paid']) }}">Lunas</a>
        <a href="{{ route('admin.orders', ['status' => 'pending']) }}">Menunggu</a>
        <a href="{{ route('admin.orders', ['status' => 'expired']) }}">Kedaluwarsa</a>
        <a href="{{ route('admin.orders', ['status' => 'failed']) }}">Gagal</a>
    </p>
    @include('admin.partials.orders-table', ['orders' => $orders])
    <div class="pager">
        @if ($orders->previousPageUrl())<a class="btn btn-ghost btn-small" href="{{ $orders->previousPageUrl() }}">Sebelumnya</a>@endif
        @if ($orders->nextPageUrl())<a class="btn btn-ghost btn-small" href="{{ $orders->nextPageUrl() }}">Berikutnya</a>@endif
    </div>
@endsection
