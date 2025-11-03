# Panduan Update Database PostgreSQL di Railway

Panduan ini menjelaskan cara memperbarui database PostgreSQL yang sudah ada di Railway untuk menambahkan kolom `google_id` ke tabel `users`.

## Langkah 1: Konfigurasi Koneksi Database di .env

Pastikan file `.env` Anda memiliki konfigurasi database PostgreSQL dari Railway. Biasanya Railway memberikan connection string atau informasi terpisah.

### Format 1: Menggunakan Connection String (DB_URL)
```env
DB_CONNECTION=pgsql
DB_URL=postgresql://[user]:[password]@[host]:[port]/[database]?sslmode=require
```

### Format 2: Menggunakan Variabel Terpisah
```env
DB_CONNECTION=pgsql
DB_HOST=[host dari Railway]
DB_PORT=5432
DB_DATABASE=[nama database]
DB_USERNAME=[username dari Railway]
DB_PASSWORD=[password dari Railway]
```

**Cara mendapatkan informasi database dari Railway:**
1. Login ke Railway Dashboard (https://railway.app)
2. Pilih project Anda
3. Klik pada service PostgreSQL
4. Klik tab "Variables" untuk melihat connection string atau klik "Connect" untuk mendapatkan detail koneksi

## Langkah 2: Test Koneksi Database

Sebelum menjalankan migration, pastikan koneksi database berfungsi:

```bash
php artisan migrate:status
```

Atau test koneksi langsung:

```bash
php artisan tinker
```

Kemudian di tinker:
```php
DB::connection()->getPdo();
// Jika berhasil, akan menampilkan informasi PDO connection
exit
```

## Langkah 3: Backup Database (Opsional tapi Disarankan)

Sebelum melakukan perubahan, disarankan untuk backup database terlebih dahulu jika ada data penting.

Anda bisa menggunakan pg_dump dari Railway atau melalui Railway CLI:
```bash
railway connect postgres
pg_dump -U [username] -d [database] > backup.sql
```

## Langkah 4: Menjalankan Migration

Setelah konfigurasi database benar, jalankan migration:

```bash
php artisan migrate
```

Migration ini akan menambahkan kolom `google_id` ke tabel `users`.

**Jika ada error tentang kolom sudah ada:**
Jika kolom `google_id` sudah ada sebelumnya, Anda bisa:
1. Rollback migration terakhir: `php artisan migrate:rollback`
2. Atau buat migration baru dengan check terlebih dahulu

## Langkah 5: Verifikasi Migration

Verifikasi bahwa migration berhasil:

```bash
php artisan migrate:status
```

Kolom `google_id` seharusnya sudah ada di tabel `users`.

## Langkah 6: Test di Production/Staging

Setelah migration berhasil:
1. Test login dengan Google untuk memastikan fitur berfungsi
2. Pastikan user yang sudah ada tidak terpengaruh
3. Test membuat user baru melalui Google OAuth

## Troubleshooting

### Error: "Column already exists"
Jika kolom `google_id` sudah ada:
```bash
php artisan migrate:rollback --step=1
php artisan migrate
```

### Error: "Connection refused" atau "Timeout"
1. Periksa koneksi internet
2. Pastikan Railway service PostgreSQL sedang berjalan
3. Periksa firewall atau VPN yang mungkin memblokir koneksi
4. Verifikasi kredensial database di Railway dashboard

### Error: "Permission denied"
1. Pastikan user database memiliki permission untuk ALTER TABLE
2. Jika menggunakan Railway, biasanya sudah memiliki permission yang cukup

### Migration tidak muncul di status
```bash
php artisan migrate:status
```
Jika migration tidak terdeteksi, pastikan file migration ada di folder `database/migrations/`

## Catatan Penting

1. **Jangan jalankan migration saat production memiliki traffic tinggi** - lakukan di waktu maintenance window
2. **Backup database sebelum migration** - terutama jika ada data penting
3. **Test di staging terlebih dahulu** - sebelum deploy ke production
4. **Monitor error logs** setelah migration untuk memastikan tidak ada masalah

## Menggunakan Railway CLI (Alternatif)

Jika Anda menggunakan Railway CLI, Anda bisa langsung connect ke database:

```bash
# Install Railway CLI jika belum
npm i -g @railway/cli

# Login
railway login

# Connect ke database
railway connect postgres

# Setelah connect, jalankan migration
php artisan migrate
```

## Menjalankan Migration Secara Manual via SQL

Jika `php artisan migrate` tidak berfungsi karena alasan tertentu, Anda bisa menjalankan SQL secara manual:

```sql
ALTER TABLE users ADD COLUMN google_id VARCHAR(255) NULL UNIQUE AFTER email;
CREATE UNIQUE INDEX users_google_id_unique ON users(google_id) WHERE google_id IS NOT NULL;
```

**Perhatian:** Cara manual ini tidak akan mencatat migration di tabel `migrations` Laravel.

