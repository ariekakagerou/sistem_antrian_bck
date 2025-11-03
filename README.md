# Sistem Antrian Rumah Sakit

Sistem manajemen antrian digital untuk rumah sakit yang dibangun dengan Laravel dan Livewire. Sistem ini memungkinkan pasien untuk mengambil nomor antrian secara online, petugas untuk mengelola antrian di loket, dan menampilkan informasi antrian secara real-time pada display.

## 📋 Fitur

- ✅ **Manajemen Antrian**: Pasien dapat mengambil nomor antrian untuk berbagai layanan
- ✅ **Dashboard Petugas**: Petugas dapat mengelola antrian di loket mereka
- ✅ **Display Antrian**: Tampilan real-time untuk informasi antrian
- ✅ **Authentication & Authorization**: Role-based access control (Pasien, Petugas, Admin)
- ✅ **API RESTful**: Endpoint untuk integrasi dengan aplikasi lain
- ✅ **Real-time Updates**: Auto-refresh menggunakan Livewire polling
- ✅ **Security**: Rate limiting, input validation, CSRF protection, XSS protection

## 🚀 Requirements

- **PHP**: >= 8.2
- **Composer**: >= 2.0
- **Node.js**: >= 18.x (untuk assets)
- **PostgreSQL**: >= 14 (untuk Railway)
- **Extension PHP**: 
  - pdo_pgsql
  - mbstring
  - xml
  - ctype
  - json
  - openssl

## 📦 Installation

### 1. Clone Repository

```bash
git clone <repository-url>
cd sistem_antrian_rs
```

### 2. Install Dependencies

```bash
# Install PHP dependencies
composer install

# Install Node.js dependencies (jika diperlukan)
npm install
```

### 3. Environment Configuration

Copy file `.env.example` menjadi `.env`:

```bash
cp .env.example .env
```

Edit file `.env` dan konfigurasi berikut:

```env
APP_NAME="Sistem Antrian RS"
APP_ENV=production
APP_KEY=
APP_DEBUG=false
APP_URL=https://your-domain.com

# Database Configuration untuk Railway PostgreSQL
DB_CONNECTION=pgsql
DB_HOST=your-railway-host.railway.app
DB_PORT=5432
DB_DATABASE=railway
DB_USERNAME=postgres
DB_PASSWORD=your-password

# Session Configuration
SESSION_DRIVER=database
SESSION_LIFETIME=120

# Queue Configuration (opsional)
QUEUE_CONNECTION=database
```

### 4. Generate Application Key

```bash
php artisan key:generate
```

### 5. Database Migration

```bash
# Run migrations
php artisan migrate

# (Opsional) Seed database dengan data awal
php artisan db:seed
```

### 6. Build Assets

```bash
npm run build
# atau untuk development
npm run dev
```

## 🔧 Setup Database di Railway

1. **Buat PostgreSQL Database di Railway**
   - Login ke Railway
   - Create new project
   - Add PostgreSQL service
   - Copy connection details

2. **Update `.env` dengan Railway credentials:**
   ```env
   DB_CONNECTION=pgsql
   DB_HOST=<railway-host>.railway.app
   DB_PORT=5432
   DB_DATABASE=railway
   DB_USERNAME=postgres
   DB_PASSWORD=<railway-password>
   ```

3. **Jalankan Migration:**
   ```bash
   php artisan migrate
   ```

## 🎯 Menjalankan Aplikasi

### Development Mode

```bash
# Start Laravel development server
php artisan serve

# Aplikasi akan tersedia di: http://localhost:8000
```

### Production Mode

Untuk production, gunakan web server seperti Nginx atau Apache dengan PHP-FPM. Pastikan:
- Web server dikonfigurasi untuk menggunakan `public/` sebagai document root
- Permissions untuk `storage/` dan `bootstrap/cache/` adalah writable

```bash
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

---

## ✅ Cara Mengecek Backend & Frontend Berjalan

### 🔍 1. Mengecek Backend (Laravel Server)

#### A. Cek Server Status

```bash
# Cek apakah server Laravel berjalan
curl http://localhost:8000/healthz

# Expected response:
# {"status":"ok"}
```

**Atau menggunakan browser:**
```
http://localhost:8000/healthz
```

#### B. Cek Database Connection

```bash
# Test koneksi database
php artisan tinker
```

Di dalam Tinker:
```php
DB::connection()->getPdo();
// Jika berhasil akan return PDO object
// Jika gagal akan return error

// Atau test query
DB::table('users')->count();
```

**Atau menggunakan command:**
```bash
# Test database connection
php artisan db:show

# Atau test dengan query
php artisan tinker --execute="DB::table('users')->count();"
```

#### C. Cek Routes

```bash
# List semua routes yang terdaftar
php artisan route:list

# List routes dengan filter
php artisan route:list --path=api
php artisan route:list --path=display
```

#### D. Test API Endpoints

**Test Health Check:**
```bash
curl http://localhost:8000/healthz
```

**Test API Endpoint:**
```bash
# Test GET loket (harus return list loket)
curl -X GET http://localhost:8000/api/loket

# Test GET antrian
curl -X GET http://localhost:8000/api/antrian
```

**Test dengan detail response:**
```bash
# Lihat response headers
curl -I http://localhost:8000/healthz

# Lihat full response
curl -v http://localhost:8000/healthz
```

#### E. Cek Error Logs

```bash
# Lihat log aplikasi
tail -f storage/logs/laravel.log

# Atau lihat log real-time
php artisan tail
```

#### F. Cek Configuration

```bash
# Test config database
php artisan tinker --execute="config('database.connections.pgsql');"

# Cek environment
php artisan tinker --execute="env('DB_CONNECTION');"

# Cek semua config
php artisan config:show database
```

---

### 🎨 2. Mengecek Frontend (Livewire/Blade Views)

#### A. Cek Assets Compilation

```bash
# Cek apakah assets sudah di-compile
ls -la public/js
ls -la public/css

# Build assets jika belum
npm run build
# atau untuk development
npm run dev
```

#### B. Test Public Pages (Tidak Perlu Login)

**Browser Test:**
```
http://localhost:8000/              # Homepage
http://localhost:8000/login         # Login page
http://localhost:8000/register      # Register page
http://localhost:8000/display/antrian  # Display antrian
```

**Curl Test:**
```bash
# Test homepage
curl http://localhost:8000/

# Test login page
curl http://localhost:8000/login

# Test display page
curl http://localhost:8000/display/antrian
```

#### C. Cek Livewire Components

**Test Display Antrian (Public):**
```bash
# Buka di browser atau test dengan curl
curl http://localhost:8000/display/antrian
```

Jika berhasil, akan menampilkan HTML dengan Livewire component.

**Cek Console Browser:**
- Buka Developer Tools (F12)
- Cek tab Console untuk error JavaScript
- Cek tab Network untuk request yang gagal

#### D. Cek View Files

```bash
# Test apakah view dapat di-render
php artisan tinker --execute="view('home')->render();"

# Test Livewire component
php artisan tinker --execute="view('livewire.display.display-antrian')->render();"
```

---

### 🔐 3. Mengecek Protected Routes (Perlu Login)

#### A. Test Authentication

```bash
# Test login API
curl -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{
    "email_or_whatsapp": "test@example.com",
    "password": "password123"
  }'
```

#### B. Test dengan Session Cookie

```bash
# 1. Login dulu untuk mendapatkan cookie
LOGIN_RESPONSE=$(curl -c cookies.txt -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{
    "email_or_whatsapp": "test@example.com",
    "password": "password123"
  }')

# 2. Gunakan cookie untuk akses protected route
curl -b cookies.txt http://localhost:8000/petugas
```

---

### 📊 4. Quick Health Check Script

Buat file `check-status.sh`:

```bash
#!/bin/bash

echo "🔍 Checking Backend & Frontend Status..."
echo ""

# Check if server is running
echo "1. Checking Server Status..."
if curl -s http://localhost:8000/healthz | grep -q "ok"; then
    echo "   ✅ Server is running"
else
    echo "   ❌ Server is NOT running"
fi

# Check database connection
echo ""
echo "2. Checking Database Connection..."
if php artisan tinker --execute="DB::connection()->getPdo();" 2>&1 | grep -q "PDO"; then
    echo "   ✅ Database connection OK"
else
    echo "   ❌ Database connection FAILED"
fi

# Check routes
echo ""
echo "3. Checking Routes..."
ROUTE_COUNT=$(php artisan route:list | wc -l)
if [ $ROUTE_COUNT -gt 10 ]; then
    echo "   ✅ Routes loaded ($ROUTE_COUNT routes)"
else
    echo "   ❌ Routes not loaded properly"
fi

# Check assets
echo ""
echo "4. Checking Frontend Assets..."
if [ -d "public/js" ] && [ -d "public/css" ]; then
    echo "   ✅ Assets directory exists"
else
    echo "   ❌ Assets directory missing"
fi

# Check logs for errors
echo ""
echo "5. Checking Recent Errors..."
ERROR_COUNT=$(tail -n 100 storage/logs/laravel.log 2>/dev/null | grep -i "error" | wc -l)
if [ $ERROR_COUNT -eq 0 ]; then
    echo "   ✅ No recent errors"
else
    echo "   ⚠️  Found $ERROR_COUNT recent errors"
fi

echo ""
echo "✅ Health check complete!"
```

Jalankan script:
```bash
chmod +x check-status.sh
./check-status.sh
```

---

### 🛠️ 5. Artisan Commands untuk Debugging

```bash
# Clear semua cache
php artisan optimize:clear

# Cache config (untuk production)
php artisan config:cache

# Cache routes
php artisan route:cache

# Cache views
php artisan view:cache

# Check environment
php artisan env

# List semua commands
php artisan list

# Check queue status
php artisan queue:work --once
```

---

### 🚨 6. Troubleshooting Common Issues

#### Backend Tidak Berjalan

```bash
# Cek apakah port 8000 sudah digunakan
netstat -an | grep 8000
# atau
lsof -i :8000

# Cek error PHP
php -v
php -m | grep pdo_pgsql

# Restart server
php artisan serve --port=8000
```

#### Frontend Tidak Render

```bash
# Clear view cache
php artisan view:clear

# Rebuild assets
npm run build

# Clear browser cache (Ctrl+Shift+R atau Cmd+Shift+R)
```

#### Database Connection Error

```bash
# Test connection string
php artisan tinker --execute="DB::connection()->getPdo();"

# Cek .env file
cat .env | grep DB_

# Test dengan psql (jika terinstall)
psql -h your-host -U postgres -d railway
```

#### Livewire Tidak Bekerja

```bash
# Cek Livewire assets
php artisan livewire:publish --assets

# Clear cache
php artisan optimize:clear

# Rebuild assets
npm run build
```

---

### 📝 7. Monitoring Checklist

Gunakan checklist ini untuk memastikan semuanya berjalan:

- [ ] ✅ Server Laravel running (`php artisan serve`)
- [ ] ✅ Database connected (`php artisan tinker` → `DB::connection()`)
- [ ] ✅ Routes registered (`php artisan route:list`)
- [ ] ✅ Health check OK (`curl http://localhost:8000/healthz`)
- [ ] ✅ Assets compiled (`public/js` dan `public/css` ada)
- [ ] ✅ Public pages accessible (buka di browser)
- [ ] ✅ API endpoints responding (test dengan curl)
- [ ] ✅ No errors in logs (`storage/logs/laravel.log`)
- [ ] ✅ Livewire components loading (buka halaman Livewire)
- [ ] ✅ Authentication working (test login)

---

### 🎯 8. Quick Test Commands

```bash
# Test semua dalam satu command
curl http://localhost:8000/healthz && \
php artisan route:list | head -n 5 && \
php artisan tinker --execute="DB::table('users')->count();" && \
echo "✅ All systems operational!"
```

atau gunakan script ini untuk test lengkap:

```bash
#!/bin/bash
echo "Running comprehensive tests..."

# Test 1: Server
echo "Test 1: Server"
curl -s http://localhost:8000/healthz || echo "FAIL"

# Test 2: Database
echo "Test 2: Database"
php artisan tinker --execute="DB::table('users')->count();" || echo "FAIL"

# Test 3: Routes
echo "Test 3: Routes"
php artisan route:list | wc -l || echo "FAIL"

# Test 4: Assets
echo "Test 4: Assets"
[ -d "public/js" ] && echo "OK" || echo "FAIL"

echo "Tests completed!"
```

## 📚 Daftar Routes

### 🌐 Web Routes (Frontend)

#### Public Routes (Tidak Perlu Login)

| Method | Route | Name | Deskripsi |
|--------|-------|------|-----------|
| GET | `/` | `home` | Halaman beranda |
| GET | `/healthz` | - | Health check endpoint |
| GET | `/login` | `login` | Halaman login |
| POST | `/login` | - | Proses login (Rate limit: 5/min) |
| GET | `/register` | `register` | Halaman registrasi |
| POST | `/register` | - | Proses registrasi (Rate limit: 3/min) |
| GET | `/display` | `display.index` | Halaman display antrian |
| GET | `/display/live` | `display.live` | Display live antrian |
| GET | `/display/antrian` | `display.antrian` | Display antrian (Livewire) |
| GET | `/tentang-kami` | `tentangkami` | Halaman tentang kami |
| GET | `/pelayanan` | `pelayanan` | Halaman pelayanan |
| GET | `/jadwal-dokter` | `jadwaldokter` | Halaman jadwal dokter |
| GET | `/informasi-antrian` | `informasiantrian` | Informasi antrian |
| GET | `/kontak` | `kontak` | Halaman kontak |
| GET | `/auth/google` | `auth.google` | OAuth Google redirect |
| GET | `/auth/google/callback` | - | OAuth Google callback |

#### Protected Routes - Pasien (Role: patient/pasien)

| Method | Route | Name | Middleware |
|--------|-------|------|------------|
| GET | `/pasien` | `pasien.index` | auth, role:patient,pasien |
| GET | `/pasien/halaman` | `pasien.halaman` | auth, role:patient,pasien |

#### Protected Routes - Petugas (Role: petugas/admin)

| Method | Route | Name | Middleware |
|--------|-------|------|------------|
| GET | `/petugas` | `petugas.index` | auth, role:petugas,admin |
| GET | `/petugas/loket` | `petugas.loket` | auth, role:petugas,admin |

#### Auth Routes

| Method | Route | Name | Middleware |
|--------|-------|------|------------|
| POST | `/logout` | `logout` | auth |

---

### 🔌 API Routes (Backend)

Base URL API: `/api`

#### Authentication API

| Method | Route | Controller | Rate Limit |
|--------|-------|------------|------------|
| POST | `/api/register` | `AuthController@registerApi` | 3/min |
| POST | `/api/login` | `AuthController@loginApi` | 5/min |

**Request Body Register:**
```json
{
  "email_or_whatsapp": "user@example.com",
  "password": "Password123",
  "password_confirmation": "Password123",
  "role": "patient"
}
```

**Request Body Login:**
```json
{
  "email_or_whatsapp": "user@example.com",
  "password": "Password123"
}
```

#### Loket API

| Method | Route | Controller | Deskripsi |
|--------|-------|------------|-----------|
| GET | `/api/loket` | `LoketController@index` | List semua loket |
| POST | `/api/loket` | `LoketController@store` | Create loket baru |
| GET | `/api/loket/{id}` | `LoketController@show` | Detail loket |
| PUT | `/api/loket/{id}` | `LoketController@update` | Update loket |
| DELETE | `/api/loket/{id}` | `LoketController@destroy` | Delete loket |

#### Antrian API

| Method | Route | Controller | Deskripsi |
|--------|-------|------------|-----------|
| GET | `/api/antrian` | `AntrianController@index` | List semua antrian |
| POST | `/api/antrian/{loket}` | `AntrianController@store` | Create antrian baru |
| PUT | `/api/antrian/{id}/status` | `AntrianController@updateStatus` | Update status antrian |
| GET | `/api/antrian/dipanggil` | `AntrianController@sedangDipanggil` | Antrian yang sedang dipanggil |
| GET | `/api/antrian/menunggu/{loket}` | `AntrianController@menungguPerLoket` | Antrian menunggu per loket |

---

## 📝 Contoh Penggunaan API

### 1. Register User Baru

```bash
curl -X POST http://localhost:8000/api/register \
  -H "Content-Type: application/json" \
  -d '{
    "email_or_whatsapp": "pasien@example.com",
    "password": "Password123",
    "password_confirmation": "Password123",
    "role": "patient"
  }'
```

**Response:**
```json
{
  "success": true,
  "message": "Registrasi berhasil",
  "data": {
    "id": 1,
    "username": "pasien",
    "fullname": "User",
    "email": "pasien@example.com",
    "whatsapp": null,
    "role": "patient"
  }
}
```

### 2. Login

```bash
curl -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{
    "email_or_whatsapp": "pasien@example.com",
    "password": "Password123"
  }'
```

### 3. Get List Loket

```bash
curl -X GET http://localhost:8000/api/loket \
  -H "Content-Type: application/json"
```

### 4. Create Antrian Baru

```bash
curl -X POST http://localhost:8000/api/antrian/1 \
  -H "Content-Type: application/json" \
  -H "Cookie: laravel_session=..."
```

### 5. Update Status Antrian

```bash
curl -X PUT http://localhost:8000/api/antrian/1/status \
  -H "Content-Type: application/json" \
  -H "Cookie: laravel_session=..." \
  -d '{
    "status": "dipanggil"
  }'
```

---

## 🔐 Security Features

1. **Rate Limiting**
   - Login: 5 attempts per minute
   - Register: 3 attempts per minute
   - API endpoints: Protected dengan throttle

2. **Input Validation**
   - Strong password requirements (uppercase, lowercase, number)
   - Email validation dengan DNS check
   - Phone number validation
   - XSS protection dengan sanitization

3. **Authorization**
   - Role-based access control (RBAC)
   - Policy-based authorization untuk models
   - Middleware protection untuk routes

4. **Security Headers**
   - X-Content-Type-Options: nosniff
   - X-Frame-Options: SAMEORIGIN
   - X-XSS-Protection: 1; mode=block
   - Content-Security-Policy
   - Referrer-Policy

5. **Session Security**
   - Session regeneration setelah login
   - Session invalidation setelah logout
   - CSRF protection aktif

---

## 🧪 Testing

```bash
# Run PHPUnit tests
php artisan test

# Run specific test
php artisan test --filter TestName
```

---

## 📊 Database Schema

### Tables

- **users**: User accounts (pasien, petugas, admin)
- **lokets**: Loket/layanan tersedia
- **antrians**: Data antrian
- **sessions**: Session storage
- **cache**: Cache storage
- **jobs**: Queue jobs

### Relationships

- `Antrian` belongs to `Loket`
- `Loket` has many `Antrian`

---

## 🐛 Troubleshooting

### Error: "SQLSTATE[08006] [7] could not connect to server"

**Solusi:** 
- Pastikan database Railway sudah running
- Check credentials di `.env`
- Test connection: `php artisan tinker` lalu `DB::connection()->getPdo();`

### Error: "Class 'Livewire' not found"

**Solusi:**
```bash
composer require livewire/livewire
php artisan vendor:publish --tag=livewire:config
```

### Error: "Session driver not supported"

**Solusi:**
```bash
# Pastikan menggunakan database untuk session
php artisan session:table
php artisan migrate
```

### Error: "Route [petugas.index] not defined"

**Solusi:**
```bash
# Clear route cache
php artisan route:clear
php artisan config:clear
php artisan cache:clear
```

---

## 📖 Dokumentasi Lengkap

### Roles yang Tersedia

- **patient/pasien**: Pasien yang dapat mengambil antrian
- **petugas**: Petugas loket yang mengelola antrian
- **admin**: Administrator dengan akses penuh

### Status Antrian

- **menunggu**: Antrian sedang menunggu
- **dipanggil**: Antrian sedang dipanggil
- **selesai**: Antrian sudah selesai

---

## 🤝 Contributing

1. Fork repository
2. Create feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to branch (`git push origin feature/AmazingFeature`)
5. Open Pull Request

---

## 📄 License

Proprietary - All rights reserved

---

## 📞 Support

Untuk pertanyaan atau support, silakan hubungi:
- Email: support@example.com
- Issues: [GitHub Issues](https://github.com/your-repo/issues)

---

## 🔄 Changelog

### v1.0.0 (2025)
- Initial release
- Authentication system
- Antrian management
- Display system
- API endpoints
- Security features

---

**Happy Coding! 🚀**
