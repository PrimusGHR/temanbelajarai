@extends('layouts.app')

@section('title', 'Masuk admin — Teman Belajar AI')

@push('head')
    <meta name="robots" content="noindex">
@endpush

@section('content')
<section>
    <div class="wrap" style="max-width:480px">
        <div class="form-card">
            <h1>Masuk admin</h1>
            <form method="post" action="{{ route('login') }}">
                @csrf
                <div class="field">
                    <label for="email">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username">
                    @error('email')<div class="error">{{ $message }}</div>@enderror
                </div>
                <div class="field">
                    <label for="password">Kata sandi</label>
                    <input id="password" type="password" name="password" required autocomplete="current-password">
                </div>
                <div class="field">
                    <label class="check"><input type="checkbox" name="remember" value="1"> <span>Ingat saya</span></label>
                </div>
                <button class="btn btn-teal" type="submit">Masuk</button>
            </form>
        </div>
    </div>
</section>
@endsection
