@extends('layouts.app')

@section('header-right')
    <a class="btn btn-small" href="#{{ $canSell ? 'beli' : 'daftar' }}">{{ $canSell ? 'Beli ebook' : 'Daftar minat' }}</a>
@endsection

@section('content')
<section class="hero">
    <div class="wrap">
        <div class="hero-text">
            <span class="badge">Ebook panduan · untuk usia 50+</span>
            <h1>Tidak Ada Kata Terlambat: Belajar AI di Usia 50+</h1>
            <p class="lead">Panduan pelan-pelan, tanpa istilah rumit, untuk memakai AI di HP Anda: menulis surat, mencari informasi, merencanakan usaha, dan tetap aman dari penipuan. Cukup 15 menit sehari selama 7 hari.</p>
            @if ($canSell)
                <p class="price">{{ $price }}</p>
                <a class="btn" href="#beli">Beli sekarang</a>
            @else
                <p><strong>Ebook sedang ditulis.</strong> Daftar sekarang supaya Anda dikabari pertama kali, dengan harga perkenalan.</p>
                <a class="btn" href="#daftar">Daftar minat — gratis</a>
            @endif
        </div>
        <div class="hero-art">
            <img src="{{ asset('img/logo.png') }}" alt="Logo Teman Belajar AI: dua gelembung obrolan" width="320" height="320">
        </div>
    </div>
</section>

<section class="alt">
    <div class="wrap">
        <h2>Apakah Anda pernah merasa begini?</h2>
        <div class="grid">
            <div class="card"><h3>"AI itu urusan anak muda."</h3><p>Banyak orang seusia kita merasa sudah terlambat. Padahal memakai AI semudah mengirim pesan WhatsApp.</p></div>
            <div class="card"><h3>"Takut salah pencet."</h3><p>Ebook ini menuntun langkah demi langkah, dengan gambar layar HP dan contoh yang tinggal disalin.</p></div>
            <div class="card"><h3>"Banyak iklan AI yang mencurigakan."</h3><p>Anda akan belajar membedakan manfaat nyata AI dari janji "kaya cepat" yang menyesatkan.</p></div>
        </div>
    </div>
</section>

<section>
    <div class="wrap narrow">
        <h2>Isi ebook</h2>
        <p>Sembilan bagian pendek. Setiap bagian bisa dibaca 10–15 menit dan ditutup dengan satu latihan.</p>
        <ol class="chapters">
            <li><strong>Kenapa belajar AI di usia 50+</strong><span>Rasa takut yang wajar, dan apa yang akan Anda dapat.</span></li>
            <li><strong>AI itu apa?</strong><span>Penjelasan tanpa istilah teknis: apa yang bisa dan tidak bisa.</span></li>
            <li><strong>Hari 1 — Memasang dan mencoba AI di HP</strong><span>Langkah demi langkah, dengan gambar layar.</span></li>
            <li><strong>Hari 2 — Cara bertanya yang benar</strong><span>Rumus sederhana supaya jawaban AI pas dengan kebutuhan.</span></li>
            <li><strong>Hari 3 — AI untuk menulis</strong><span>Surat resmi, ucapan, pesan WhatsApp, sambutan acara.</span></li>
            <li><strong>Hari 4 — AI untuk urusan sehari-hari</strong><span>Memahami istilah, membuat anggaran, membandingkan pilihan.</span></li>
            <li><strong>Hari 5 — AI untuk usaha kecil dan masa pensiun</strong><span>Ide usaha, rencana sederhana, teks promosi.</span></li>
            <li><strong>Hari 6 — Aman dari penipuan dan hoaks</strong><span>AI bisa salah; data apa yang tidak boleh dibagikan.</span></li>
            <li><strong>Hari 7 — Kebiasaan baru</strong><span>Rutinitas 15 menit sehari dan langkah selanjutnya.</span></li>
        </ol>
        <p style="margin-top:16px"><strong>Bonus:</strong> 50 contoh perintah siap salin, dikelompokkan per kebutuhan.</p>
    </div>
</section>

<section class="alt">
    <div class="wrap narrow">
        <h2>Ditulis oleh orang seusia Anda</h2>
        <p>Ebook ini ditulis oleh seorang pegawai BUMN dengan 37 tahun pengalaman kerja, yang mulai belajar AI di usia 50-an. Semua contohnya diambil dari kebutuhan nyata: menulis surat, menyiapkan masa pensiun, dan merintis usaha kecil.</p>
        <ul class="checks">
            <li>Bahasa sehari-hari, huruf besar, nyaman dibaca di HP</li>
            <li>Format PDF, bisa dibaca kapan saja tanpa internet</li>
            <li>Tanpa janji kaya cepat: hanya cara memakai AI yang benar-benar berguna</li>
        </ul>
    </div>
</section>

@if ($canSell)
<section id="beli">
    <div class="wrap narrow">
        <div class="form-card">
            <h2>Beli ebook — {{ $price }}</h2>
            <p>Bayar dengan QRIS, transfer bank (virtual account), atau e-wallet. Setelah pembayaran berhasil, tautan unduhan langsung muncul di layar dan dikirim ke email Anda.</p>
            @error('payment')<div class="alert alert-err">{{ $message }}</div>@enderror
            <form method="post" action="{{ route('order.store') }}">
                @csrf
                <div class="hp" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
                <div class="field">
                    <label for="o-name">Nama</label>
                    <input id="o-name" type="text" name="name" value="{{ old('name') }}" required autocomplete="name">
                    @error('name')<div class="error">{{ $message }}</div>@enderror
                </div>
                <div class="field">
                    <label for="o-email">Email <span class="hint">— tautan unduhan dikirim ke sini</span></label>
                    <input id="o-email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email">
                    @error('email')<div class="error">{{ $message }}</div>@enderror
                </div>
                <div class="field">
                    <label for="o-wa">Nomor WhatsApp <span class="hint">(tidak wajib)</span></label>
                    <input id="o-wa" type="tel" name="whatsapp" value="{{ old('whatsapp') }}" autocomplete="tel" placeholder="08xx">
                </div>
                <div class="field">
                    <label class="check"><input type="checkbox" name="agree" value="1" @checked(old('agree'))> <span>Saya setuju dengan <a href="{{ route('terms') }}" target="_blank">Syarat &amp; Ketentuan</a>.</span></label>
                    @error('agree')<div class="error">{{ $message }}</div>@enderror
                </div>
                <button class="btn" type="submit">Lanjut ke pembayaran</button>
            </form>
        </div>
    </div>
</section>
@else
<section id="daftar">
    <div class="wrap narrow">
        <div class="form-card">
            <h2>Daftar minat — gratis</h2>
            <p>Tinggalkan nama dan nomor WhatsApp atau email Anda. Kami kabari saat ebook siap, dengan harga perkenalan.</p>
            @if (session('lead_ok'))
                <div class="alert alert-ok" role="status">{{ session('lead_ok') }}</div>
            @endif
            <form method="post" action="{{ route('leads.store', request()->only('src')) }}">
                @csrf
                <div class="hp" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
                <div class="field">
                    <label for="l-name">Nama</label>
                    <input id="l-name" type="text" name="name" value="{{ old('name') }}" required autocomplete="name">
                    @error('name')<div class="error">{{ $message }}</div>@enderror
                </div>
                <div class="field">
                    <label for="l-wa">Nomor WhatsApp</label>
                    <input id="l-wa" type="tel" name="whatsapp" value="{{ old('whatsapp') }}" autocomplete="tel" placeholder="08xx">
                    @error('whatsapp')<div class="error">{{ $message }}</div>@enderror
                </div>
                <div class="field">
                    <label for="l-email">Email <span class="hint">(boleh dikosongkan bila sudah isi WhatsApp)</span></label>
                    <input id="l-email" type="email" name="email" value="{{ old('email') }}" autocomplete="email">
                    @error('email')<div class="error">{{ $message }}</div>@enderror
                </div>
                <div class="field">
                    <label for="l-age">Usia <span class="hint">(tidak wajib)</span></label>
                    <select id="l-age" name="age_range">
                        <option value="">Pilih…</option>
                        @foreach (['<40' => 'Di bawah 40', '40-49' => '40–49', '50-59' => '50–59', '60+' => '60 ke atas'] as $v => $t)
                            <option value="{{ $v }}" @selected(old('age_range') === $v)>{{ $t }}</option>
                        @endforeach
                    </select>
                </div>
                <button class="btn" type="submit">Kabari saya</button>
                <p class="hint" style="margin-top:12px">Data Anda hanya dipakai untuk mengabari soal ebook ini. Lihat <a href="{{ route('privacy') }}">Kebijakan Privasi</a>.</p>
            </form>
        </div>
    </div>
</section>
@endif

<section>
    <div class="wrap narrow">
        <h2>Pertanyaan yang sering diajukan</h2>
        <details><summary>Apakah saya perlu pandai teknologi?</summary><p>Tidak. Kalau Anda bisa mengirim pesan WhatsApp, Anda bisa mengikuti ebook ini.</p></details>
        <details><summary>Aplikasi AI apa yang dipakai? Apakah berbayar?</summary><p>Ebook memakai aplikasi AI yang punya versi gratis, seperti Claude, ChatGPT, dan Gemini. Anda tidak wajib berlangganan.</p></details>
        <details><summary>Bentuk ebooknya seperti apa?</summary><p>File PDF dengan huruf besar, nyaman dibaca di HP, tablet, atau dicetak.</p></details>
        <details><summary>Bagaimana cara menerima ebook setelah membayar?</summary><p>Setelah pembayaran berhasil, tombol unduh langsung muncul di layar. Tautan unduhan juga dikirim ke email Anda.</p></details>
        <details><summary>Apakah ebook ini menjanjikan penghasilan?</summary><p>Tidak. Ebook ini mengajarkan cara memakai AI untuk keperluan sehari-hari. Kami tidak menjanjikan penghasilan apa pun.</p></details>
    </div>
</section>
@endsection
