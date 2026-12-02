# Buku Tamu Digital Sekolah (Laravel 11/12)

Folder ini adalah **overlay**: salin ke project Laravel baru.

## Instalasi
```bash
composer create-project laravel/laravel buku-tamu
cd buku-tamu
composer require barryvdh/laravel-dompdf maatwebsite/excel simplesoftwareio/simple-qrcode
# salin isi folder ini (app, config, database, resources, routes) ke project, timpa jika ditanya
```
Atur `.env`:
```
APP_NAME="Buku Tamu SMA ..."
APP_TIMEZONE=Asia/Jakarta
APP_URL=https://domain-anda
FONNTE_TOKEN=                   # opsional, notifikasi WhatsApp
```
Lalu:
```bash
php artisan migrate --seed
php artisan storage:link
php artisan serve
```
- Halaman tamu: `/`  · Login petugas: `/login`
- Admin: admin@sekolah.test / password · Petugas: piket@sekolah.test / password (**ganti segera!**)
- Kamera browser hanya jalan di **HTTPS** atau `localhost`.
- Isi nomor WhatsApp guru (format 62812...) di menu Guru/Staf agar notifikasi terkirim.
- Menu "QR Code": cetak & tempel di gerbang/resepsionis.
