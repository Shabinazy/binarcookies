# BinarCookies

Aplikasi demo pre-order cookies berbasis Laravel. Gunakan data fiktif untuk mencoba katalog, akun pelanggan, alamat, keranjang, checkout, chat dan notifikasi. Tidak ada pembayaran atau pengiriman sungguhan.

## Render

Gunakan **New → Blueprint** dengan repositori ini dan cabang main. `render.yaml` menyiapkan layanan Docker gratis, rahasia aplikasi dan sandi acak untuk admin. Alamat admin adalah `admin@binarcookies.test`. Pemilik layanan dapat melihat nilai `DEMO_ADMIN_PASSWORD` di pengaturan Environment. Pengunjung mendaftar melalui `/register`.

SQLite, sesi, dan unggahan pada disk lokal bersifat sementara di paket gratis. Perubahan bisa hilang saat layanan berhenti, dibangun ulang, atau dimulai ulang. Gunakan basis data dan penyimpanan berkas permanen sebelum menerima transaksi nyata.

## Pengembangan

Gunakan PHP 8.3 atau lebih baru, Composer, serta ekstensi SQLite, mbstring dan fileinfo. Salin `.env.example` menjadi `.env`, isi `DEMO_ADMIN_PASSWORD` dengan sandi unik dan buat file kosong `database/database.sqlite`. Jalankan perintah berikut pada instalasi baru dengan database kosong.

```sh
composer install
php artisan key:generate
php artisan migrate --seed
php artisan test
php artisan serve
```

Aset tampilan disertakan di `public/bakery`. Bukti simulasi disimpan privat dan dapat diakses hanya oleh pemilik pesanan atau admin. Database, sesi, kredensial dan berkas pelanggan dari instalasi XAMPP tidak termasuk.
