# Honda Bintang Motor - Sistem Booking Service

Sistem booking service berbasis Laravel untuk Honda Bintang Motor.

## Akun Awal

| Role | Email | Password |
|---|---|---|
| Admin | admin@bintangmotor.com | Admin123! |
| Pelanggan | pelanggan@bintangmotor.com | Pelanggan123! |

Wajib ganti password default setelah deployment.

## Instalasi Lokal

```bash
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Untuk MySQL, isi `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` pada `.env`.

## Pengujian

```bash
php artisan test
```

## Deployment Render

1. Push source ke GitHub.
2. Buat Web Service Docker melalui `render.yaml`.
3. Tambahkan MySQL cloud yang kompatibel.
4. Isi `APP_KEY`, `APP_ENV`, `APP_DEBUG`, `APP_URL`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD`.
   Render juga harus memakai `MYSQL_ATTR_SSL_CA=/etc/ssl/certs/ca-certificates.crt` dan `MYSQL_ATTR_SSL_VERIFY_SERVER_CERT=true` agar koneksi TiDB Cloud memakai TLS yang tervalidasi.
5. Jalankan:

```bash
php artisan migrate --force --seed
php artisan storage:link
php artisan optimize
```

Generate APP_KEY dengan `php artisan key:generate --show`. Jangan menyimpan secret pada repository.

## Struktur Dokumen

- `docs/diagrams/`: diagram Mermaid.
- `docs/screenshots/`: screenshot aplikasi yang dijalankan.
- `docs/laporan/`: laporan DOCX dan PDF.
