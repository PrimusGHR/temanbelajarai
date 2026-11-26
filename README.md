# Teman Belajar AI — temanbelajarai.online

Website penjualan ebook **Tidak Ada Kata Terlambat: Belajar AI di Usia 50+**.
Laravel 12, PHP 8.2+, MySQL. Tanpa Node/Vite: CSS biasa di `public/css/app.css`.

## Fitur

| Bagian | Alamat | Keterangan |
| --- | --- | --- |
| Halaman depan | `/` | Pengenalan ebook. `EBOOK_ON_SALE=false` → formulir daftar minat; `true` → formulir beli |
| Daftar minat | `POST /daftar-minat` | Simpan nama, WA/email, usia. Tambah `?src=fb` / `?src=ig` di link iklan untuk melacak sumber |
| Beli | `POST /beli` | Buat pesanan → diarahkan ke halaman bayar Midtrans (QRIS, VA, e-wallet) |
| Status pesanan | `/pesanan/{kode}` | Cek status otomatis; tombol unduh muncul setelah lunas |
| Unduh | `/unduh/{token}` | File PDF dari `storage/app/private/ebook/ebook.pdf`, maks. 10× per pesanan |
| Notifikasi Midtrans | `POST /midtrans/notification` | Diverifikasi signature + dicek ulang ke API Midtrans |
| Admin | `/admin` | Ringkasan, daftar minat (unduh CSV), pesanan (kirim ulang email), unggah PDF |

Tombol beli hanya muncul bila **ketiganya** terpenuhi: `EBOOK_ON_SALE=true`, file PDF sudah diunggah, dan `MIDTRANS_SERVER_KEY` terisi.

## Menjalankan di Laragon (lokal)

```bash
cd C:\laragon\www
git clone git@github.com:<akun>/temanbelajarai.git
cd temanbelajarai
composer install
copy .env.example .env
php artisan key:generate
# buat database "temanbelajarai" di HeidiSQL/phpMyAdmin Laragon
php artisan migrate
php artisan admin:buat email-anda@contoh.com "Admin"
```

Buka http://temanbelajarai.test (Laragon membuat host otomatis). Email ditulis ke `storage/logs/laravel.log` selama `MAIL_MAILER=log`.

## Pemasangan di Hostinger

1. **hPanel → Websites → Add website** → domain `temanbelajarai.online` (pilih situs kosong/PHP, bukan pembuat website AI). Set **PHP 8.3** di *Advanced → PHP Configuration*.
2. **Databases → MySQL**: buat database + user, catat namanya (format `u123456789_...`).
3. **Emails**: buat `halo@temanbelajarai.online` untuk mengirim link unduhan.
4. SSH ke server, lalu:

```bash
cd ~/domains/temanbelajarai.online

# Repo private: buat deploy key sekali saja, lalu tempel isi .pub di
# GitHub → repo → Settings → Deploy keys (read-only).
ssh-keygen -t ed25519 -f ~/.ssh/temanbelajarai -N "" -C "hostinger-temanbelajarai"
cat ~/.ssh/temanbelajarai.pub
cat >> ~/.ssh/config <<'EOF'
Host github-temanbelajarai
  HostName github.com
  User git
  IdentityFile ~/.ssh/temanbelajarai
EOF

git clone git@github-temanbelajarai:<akun>/temanbelajarai.git laravel
cd laravel
composer install --no-dev --optimize-autoloader
cp .env.example .env
nano .env          # isi bagian di bawah
php artisan key:generate
php artisan migrate --force
php artisan admin:buat email-anda@contoh.com "Admin"
php artisan config:cache && php artisan route:cache && php artisan view:cache

# Arahkan public_html ke folder public Laravel
cd ~/domains/temanbelajarai.online
mv public_html public_html_lama
ln -s laravel/public public_html
```

Isi `.env` produksi:

```
APP_ENV=production
APP_DEBUG=false
APP_URL=https://temanbelajarai.online
DB_DATABASE=u123..._temanbelajarai
DB_USERNAME=u123..._tba
DB_PASSWORD=...
MAIL_MAILER=smtp
MAIL_PASSWORD=...            # kata sandi email halo@
CONTACT_EMAIL=halo@temanbelajarai.online
CONTACT_WHATSAPP=08...       # nomor khusus usaha, bukan nomor pribadi
```

5. Aktifkan **SSL** gratis di hPanel (biasanya otomatis).

### Memperbarui setelah ada perubahan kode

```bash
cd ~/domains/temanbelajarai.online/laravel
git pull
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan optimize:clear && php artisan config:cache && php artisan route:cache && php artisan view:cache
```

## Midtrans

1. Daftar di https://dashboard.midtrans.com (butuh KTP; NPWP/badan usaha bila diminta). Data ini hanya dilihat Midtrans; nama merchant yang tampil ke pembeli bisa "Teman Belajar AI".
2. Mulai di **Sandbox**: *Settings → Access Keys* → salin Server Key & Client Key ke `.env`, `MIDTRANS_IS_PRODUCTION=false`.
3. *Settings → Payment → Notification URL*: `https://temanbelajarai.online/midtrans/notification`
4. *Finish Redirect URL*: `https://temanbelajarai.online/midtrans/selesai`
5. Uji: unggah PDF contoh di `/admin/ebook`, set `EBOOK_ON_SALE=true`, beli, lalu bayar memakai simulator sandbox Midtrans. Pastikan status berubah menjadi Lunas dan email terkirim.
6. Siap jualan: ajukan aktivasi Production di dashboard (Midtrans memeriksa halaman produk, harga, Syarat & Ketentuan, Kebijakan Privasi, dan kontak — semuanya sudah ada). Ganti ke kunci Production dan `MIDTRANS_IS_PRODUCTION=true`, lalu `php artisan config:cache`.

Setiap kali `.env` diubah di server, jalankan `php artisan config:cache`.
