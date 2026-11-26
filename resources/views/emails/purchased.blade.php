<!doctype html>
<html lang="id">
<body style="margin:0;background:#FBF7F0;font-family:Arial,Helvetica,sans-serif;color:#1E2A29">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#FBF7F0;padding:24px 0">
<tr><td align="center">
<table role="presentation" width="560" cellpadding="0" cellspacing="0" style="max-width:560px;width:100%;background:#ffffff;border-radius:16px;padding:32px">
<tr><td style="font-size:18px;line-height:1.6">
    <p style="font-size:22px;font-weight:bold;color:#0F5F5C;margin:0 0 16px">Terima kasih, {{ $order->name }}!</p>
    <p>Pembayaran untuk ebook <strong>{{ config('ebook.title') }}</strong> sudah kami terima.</p>
    <p>Tekan tombol di bawah ini untuk mengunduh ebook Anda:</p>
    <p style="margin:28px 0">
        <a href="{{ route('order.download', $order->download_token) }}" style="background:#E8833A;color:#ffffff;text-decoration:none;font-weight:bold;padding:16px 28px;border-radius:999px;display:inline-block">Unduh ebook (PDF)</a>
    </p>
    <p style="font-size:15px;color:#4A5856">Nomor pesanan: {{ $order->code }}<br>
    Tautan ini bisa dipakai hingga {{ config('ebook.download_limit') }} kali. Simpan file PDF di HP Anda supaya bisa dibaca kapan saja.<br>
    Status pesanan: <a href="{{ route('order.show', $order) }}" style="color:#0F5F5C">{{ route('order.show', $order) }}</a></p>
    <p style="font-size:15px;color:#4A5856">Selamat belajar. Tidak ada kata terlambat!<br>— Teman Belajar AI</p>
</td></tr>
</table>
</td></tr>
</table>
</body>
</html>
