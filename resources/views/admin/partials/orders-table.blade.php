<div class="table-box">
    <table>
        <thead>
        <tr><th>Tanggal</th><th>Kode</th><th>Nama</th><th>Email</th><th>WhatsApp</th><th>Nominal</th><th>Status</th><th>Bayar via</th><th>Unduh</th><th></th></tr>
        </thead>
        <tbody>
        @forelse ($orders as $o)
            <tr>
                <td>{{ $o->created_at->format('d/m/Y H:i') }}</td>
                <td><a href="{{ route('order.show', $o) }}" target="_blank">{{ $o->code }}</a></td>
                <td>{{ $o->name }}</td>
                <td>{{ $o->email }}</td>
                <td>{{ $o->whatsapp }}</td>
                <td>{{ \App\Support\Ebook::rupiah($o->amount) }}</td>
                <td><span class="status status-{{ $o->status }}">{{ $o->statusLabel() }}</span></td>
                <td>{{ $o->payment_type }}</td>
                <td>{{ $o->download_count }}×</td>
                <td>
                    @if ($o->isPaid())
                        <form method="post" action="{{ route('admin.orders.resend', $o) }}">@csrf<button class="btn btn-ghost btn-small" type="submit">Kirim ulang email</button></form>
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="10">Belum ada pesanan.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
