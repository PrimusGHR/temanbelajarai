@extends('layouts.app')

@push('head')
    <meta name="robots" content="noindex">
@endpush

@section('header-right')
    <nav class="admin-nav" aria-label="Menu admin">
        <a href="{{ route('admin.dashboard') }}">Ringkasan</a>
        <a href="{{ route('admin.leads') }}">Daftar minat</a>
        <a href="{{ route('admin.orders') }}">Pesanan</a>
        <a href="{{ route('admin.ebook') }}">File ebook</a>
        <form method="post" action="{{ route('admin.logout') }}">@csrf<button class="btn btn-ghost btn-small" type="submit">Keluar</button></form>
    </nav>
@endsection

@section('content')
<section>
    <div class="wrap">
        @if (session('ok'))<div class="alert alert-ok" role="status">{{ session('ok') }}</div>@endif
        @yield('admin')
    </div>
</section>
@endsection
