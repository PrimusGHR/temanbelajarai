@extends('admin.layout')

@section('title', 'File ebook — Admin')

@section('admin')
    <div class="narrow">
        <h1>File ebook</h1>
        @if ($exists)
            <p>File saat ini: <strong>{{ number_format($size / 1048576, 1, ',', '.') }} MB</strong>, diperbarui {{ \Illuminate\Support\Carbon::createFromTimestamp($updated)->timezone(config('app.timezone'))->translatedFormat('j F Y H:i') }}.</p>
        @else
            <div class="alert alert-err">Belum ada file ebook. Tombol beli baru muncul setelah file diunggah.</div>
        @endif
        <div class="form-card">
            <form method="post" action="{{ route('admin.ebook.upload') }}" enctype="multipart/form-data">
                @csrf
                <div class="field">
                    <label for="pdf">Unggah PDF {{ $exists ? 'baru (menggantikan yang lama)' : '' }}</label>
                    <input id="pdf" type="file" name="pdf" accept="application/pdf" required>
                    @error('pdf')<div class="error">{{ $message }}</div>@enderror
                    <p class="hint">Maksimal 50 MB. Pembeli lama otomatis mendapat versi terbaru saat mengunduh.</p>
                </div>
                <button class="btn btn-teal" type="submit">Unggah</button>
            </form>
        </div>
    </div>
@endsection
