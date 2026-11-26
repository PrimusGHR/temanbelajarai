@extends('admin.layout')

@section('title', 'Daftar minat — Admin')

@section('admin')
    <h1>Daftar minat</h1>
    <p><a class="btn btn-teal btn-small" href="{{ route('admin.leads.csv') }}">Unduh semua (CSV / Excel)</a></p>
    <div class="table-box">
        <table>
            <thead><tr><th>Tanggal</th><th>Nama</th><th>WhatsApp</th><th>Email</th><th>Usia</th><th>Sumber</th></tr></thead>
            <tbody>
            @forelse ($leads as $l)
                <tr>
                    <td>{{ $l->created_at->format('d/m/Y H:i') }}</td>
                    <td>{{ $l->name }}</td>
                    <td>
                        @if ($wa = \App\Support\Ebook::waNumber($l->whatsapp))
                            <a href="https://wa.me/{{ $wa }}" target="_blank" rel="noopener">{{ $l->whatsapp }}</a>
                        @endif
                    </td>
                    <td>{{ $l->email }}</td>
                    <td>{{ $l->age_range }}</td>
                    <td>{{ $l->source }}</td>
                </tr>
            @empty
                <tr><td colspan="6">Belum ada pendaftar.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="pager">
        @if ($leads->previousPageUrl())<a class="btn btn-ghost btn-small" href="{{ $leads->previousPageUrl() }}">Sebelumnya</a>@endif
        @if ($leads->nextPageUrl())<a class="btn btn-ghost btn-small" href="{{ $leads->nextPageUrl() }}">Berikutnya</a>@endif
    </div>
@endsection
