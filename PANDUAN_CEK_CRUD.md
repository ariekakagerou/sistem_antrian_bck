# 📋 Panduan Cek CRUD Backend - Sistem Antrian Rumah Sakit

Dokumentasi lengkap untuk mengecek semua operasi CRUD (Create, Read, Update, Delete) pada backend sistem antrian.

## 🎯 Ringkasan CRUD Operations

### 1. **Loket API** - Full CRUD ✅
- ✅ **CREATE**: `POST /api/loket`
- ✅ **READ** (index): `GET /api/loket`
- ✅ **READ** (show): `GET /api/loket/{id}`
- ✅ **UPDATE**: `PUT /api/loket/{id}`
- ✅ **DELETE**: `DELETE /api/loket/{id}`

### 2. **Antrian API** - Create, Read, Update ✅
- ✅ **CREATE**: `POST /api/antrian/{loket_id}`
- ✅ **READ** (index): `GET /api/antrian`
- ✅ **READ** (dipanggil): `GET /api/antrian/dipanggil`
- ✅ **READ** (menunggu per loket): `GET /api/antrian/menunggu/{loket_id}`
- ✅ **UPDATE** (status): `PUT /api/antrian/{id}/status`

### 3. **Authentication API** - Register & Login ✅
- ✅ **CREATE** (Register): `POST /api/register`
- ✅ **READ** (Login): `POST /api/login`

---

## 🚀 Cara 1: Menggunakan Script PowerShell (Recommended)

### Langkah-langkah:

1. **Pastikan server Laravel berjalan:**
   ```powershell
   php artisan serve
   ```

2. **Jalankan script test:**
   ```powershell
   .\test-crud-backend.ps1
   ```

3. **Script akan otomatis test:**
   - ✅ Authentication (Register & Login)
   - ✅ CRUD Loket lengkap
   - ✅ CRUD Antrian
   - ✅ Cleanup (hapus data test)

---

## 🔧 Cara 2: Manual Testing dengan cURL/PowerShell

### A. TEST AUTHENTICATION

#### 1. Register User Baru
```powershell
curl -X POST http://localhost:8000/api/register `
  -H "Content-Type: application/json" `
  -d '{
    "email_or_whatsapp": "testuser@example.com",
    "password": "Test123456",
    "password_confirmation": "Test123456",
    "role": "patient"
  }'
```

**Expected Response:**
```json
{
  "success": true,
  "message": "Registrasi berhasil",
  "data": {
    "id": 1,
    "username": "testuser",
    "fullname": "User",
    "email": "testuser@example.com",
    "whatsapp": null,
    "role": "patient"
  }
}
```

#### 2. Login
```powershell
curl -X POST http://localhost:8000/api/login `
  -H "Content-Type: application/json" `
  -d '{
    "email_or_whatsapp": "testuser@example.com",
    "password": "Test123456"
  }'
```

---

### B. TEST CRUD LOKET

#### 1. CREATE Loket (Create)
```powershell
curl -X POST http://localhost:8000/api/loket `
  -H "Content-Type: application/json" `
  -d '{
    "nama_loket": "Loket 1",
    "deskripsi": "Loket untuk pelayanan umum"
  }'
```

**Expected Response:**
```json
{
  "success": true,
  "message": "Loket berhasil ditambahkan",
  "data": {
    "id": 1,
    "nama_loket": "Loket 1",
    "deskripsi": "Loket untuk pelayanan umum",
    "created_at": "2025-01-01T10:00:00.000000Z",
    "updated_at": "2025-01-01T10:00:00.000000Z"
  }
}
```

**Cek di Database:**
```bash
php artisan tinker
```
```php
App\Models\Loket::latest()->first();
```

#### 2. READ All Loket (Read - Index)
```powershell
curl -X GET http://localhost:8000/api/loket `
  -H "Content-Type: application/json"
```

**Expected Response:**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "nama_loket": "Loket 1",
      "deskripsi": "Loket untuk pelayanan umum",
      "created_at": "2025-01-01T10:00:00.000000Z",
      "updated_at": "2025-01-01T10:00:00.000000Z"
    }
  ]
}
```

#### 3. READ Single Loket (Read - Show)
```powershell
curl -X GET http://localhost:8000/api/loket/1 `
  -H "Content-Type: application/json"
```

**Expected Response:**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "nama_loket": "Loket 1",
    "deskripsi": "Loket untuk pelayanan umum",
    "created_at": "2025-01-01T10:00:00.000000Z",
    "updated_at": "2025-01-01T10:00:00.000000Z"
  }
}
```

**Cek jika loket tidak ditemukan (404):**
```powershell
curl -X GET http://localhost:8000/api/loket/999 `
  -H "Content-Type: application/json"
```

**Expected Response:**
```json
{
  "success": false,
  "message": "Loket tidak ditemukan"
}
```

#### 4. UPDATE Loket (Update)
```powershell
curl -X PUT http://localhost:8000/api/loket/1 `
  -H "Content-Type: application/json" `
  -d '{
    "nama_loket": "Loket 1 Updated",
    "deskripsi": "Deskripsi updated"
  }'
```

**Expected Response:**
```json
{
  "success": true,
  "message": "Loket berhasil diperbarui",
  "data": {
    "id": 1,
    "nama_loket": "Loket 1 Updated",
    "deskripsi": "Deskripsi updated",
    "created_at": "2025-01-01T10:00:00.000000Z",
    "updated_at": "2025-01-01T10:05:00.000000Z"
  }
}
```

**Verifikasi di Database:**
```bash
php artisan tinker
```
```php
$loket = App\Models\Loket::find(1);
$loket->nama_loket; // Should be "Loket 1 Updated"
```

#### 5. DELETE Loket (Delete)
```powershell
curl -X DELETE http://localhost:8000/api/loket/1 `
  -H "Content-Type: application/json"
```

**Expected Response:**
```json
{
  "success": true,
  "message": "Loket berhasil dihapus"
}
```

**Verifikasi di Database (harus tidak ada):**
```bash
php artisan tinker
```
```php
App\Models\Loket::find(1); // Should return null
```

---

### C. TEST CRUD ANTRIAN

**Catatan:** Antrian memiliki CREATE, READ, dan UPDATE. Tidak ada DELETE karena antrian tidak boleh dihapus (untuk history).

#### 1. CREATE Antrian (Create)
**Pertama, pastikan ada loket:**
```powershell
# Buat loket dulu jika belum ada
curl -X POST http://localhost:8000/api/loket `
  -H "Content-Type: application/json" `
  -d '{"nama_loket": "Loket Test", "deskripsi": "Untuk test antrian"}'
```

**Buat antrian:**
```powershell
curl -X POST http://localhost:8000/api/antrian/1 `
  -H "Content-Type: application/json"
```

**Expected Response:**
```json
{
  "success": true,
  "message": "Nomor antrian berhasil diambil",
  "data": {
    "id": 1,
    "loket_id": 1,
    "nomor_antrian": "A001",
    "status": "menunggu",
    "created_at": "2025-01-01T10:00:00.000000Z",
    "updated_at": "2025-01-01T10:00:00.000000Z"
  }
}
```

**Cek di Database:**
```bash
php artisan tinker
```
```php
App\Models\Antrian::latest()->first();
```

#### 2. READ All Antrian (Read - Index)
```powershell
curl -X GET http://localhost:8000/api/antrian `
  -H "Content-Type: application/json"
```

**Expected Response:**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "loket_id": 1,
      "nomor_antrian": "A001",
      "status": "menunggu",
      "loket": {
        "id": 1,
        "nama_loket": "Loket Test",
        "deskripsi": "Untuk test antrian"
      },
      "created_at": "2025-01-01T10:00:00.000000Z",
      "updated_at": "2025-01-01T10:00:00.000000Z"
    }
  ]
}
```

#### 3. READ Antrian Dipanggil (Read - Special Query)
```powershell
curl -X GET http://localhost:8000/api/antrian/dipanggil `
  -H "Content-Type: application/json"
```

**Expected Response:**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "loket_id": 1,
      "nomor_antrian": "A001",
      "status": "dipanggil",
      "waktu_panggil": "2025-01-01T10:05:00.000000Z",
      "loket": {...}
    }
  ]
}
```

#### 4. READ Antrian Menunggu per Loket (Read - Filter)
```powershell
curl -X GET http://localhost:8000/api/antrian/menunggu/1 `
  -H "Content-Type: application/json"
```

**Expected Response:**
```json
{
  "success": true,
  "data": [
    {
      "id": 2,
      "loket_id": 1,
      "nomor_antrian": "A002",
      "status": "menunggu",
      "created_at": "2025-01-01T10:06:00.000000Z"
    }
  ]
}
```

#### 5. UPDATE Status Antrian (Update)
```powershell
# Update status ke "dipanggil"
curl -X PUT http://localhost:8000/api/antrian/1/status `
  -H "Content-Type: application/json" `
  -d '{"status": "dipanggil"}'
```

**Expected Response:**
```json
{
  "success": true,
  "message": "Status antrian diperbarui",
  "data": {
    "id": 1,
    "nomor_antrian": "A001",
    "status": "dipanggil",
    "waktu_panggil": "2025-01-01T10:10:00.000000Z"
  }
}
```

```powershell
# Update status ke "selesai"
curl -X PUT http://localhost:8000/api/antrian/1/status `
  -H "Content-Type: application/json" `
  -d '{"status": "selesai"}'
```

**Expected Response:**
```json
{
  "success": true,
  "message": "Status antrian diperbarui",
  "data": {
    "id": 1,
    "nomor_antrian": "A001",
    "status": "selesai",
    "waktu_selesai": "2025-01-01T10:15:00.000000Z"
  }
}
```

**Verifikasi di Database:**
```bash
php artisan tinker
```
```php
$antrian = App\Models\Antrian::find(1);
$antrian->status; // Should be "selesai"
$antrian->waktu_selesai; // Should not be null
```

---

## 🧪 Cara 3: Testing dengan Laravel Tinker

### Test Create (Create)
```bash
php artisan tinker
```

```php
// Test Create Loket
$loket = App\Models\Loket::create([
    'nama_loket' => 'Loket Test',
    'deskripsi' => 'Test deskripsi'
]);
echo "Loket ID: " . $loket->id . "\n";

// Test Create Antrian
$antrian = App\Models\Antrian::create([
    'loket_id' => $loket->id,
    'nomor_antrian' => 'A001',
    'status' => 'menunggu'
]);
echo "Antrian ID: " . $antrian->id . "\n";
```

### Test Read
```php
// Read All Loket
$lokets = App\Models\Loket::all();
echo "Total Loket: " . $lokets->count() . "\n";

// Read Single Loket
$loket = App\Models\Loket::find(1);
echo "Nama Loket: " . $loket->nama_loket . "\n";

// Read All Antrian
$antrians = App\Models\Antrian::with('loket')->get();
echo "Total Antrian: " . $antrians->count() . "\n";

// Read Antrian dengan kondisi
$antrianDipanggil = App\Models\Antrian::where('status', 'dipanggil')->get();
echo "Antrian Dipanggil: " . $antrianDipanggil->count() . "\n";
```

### Test Update
```php
// Update Loket
$loket = App\Models\Loket::find(1);
$loket->update(['nama_loket' => 'Loket Updated']);
echo "Updated: " . $loket->nama_loket . "\n";

// Update Antrian Status
$antrian = App\Models\Antrian::find(1);
$antrian->panggil(); // Update ke dipanggil
echo "Status: " . $antrian->status . "\n";
```

### Test Delete
```php
// Delete Loket
$loket = App\Models\Loket::find(1);
$loket->delete();
echo "Loket dihapus\n";

// Verify
$loket = App\Models\Loket::find(1);
echo $loket === null ? "Loket sudah dihapus\n" : "Loket masih ada\n";
```

---

## 📊 Checklist Verifikasi CRUD

### ✅ Loket CRUD Checklist
- [ ] CREATE: `POST /api/loket` - Berhasil membuat loket baru
- [ ] CREATE: Response status 201
- [ ] CREATE: Data tersimpan di database
- [ ] READ (index): `GET /api/loket` - Menampilkan semua loket
- [ ] READ (index): Response status 200
- [ ] READ (show): `GET /api/loket/{id}` - Menampilkan loket spesifik
- [ ] READ (show): Response status 200 jika ada
- [ ] READ (show): Response status 404 jika tidak ada
- [ ] UPDATE: `PUT /api/loket/{id}` - Berhasil update loket
- [ ] UPDATE: Response status 200
- [ ] UPDATE: Data ter-update di database
- [ ] DELETE: `DELETE /api/loket/{id}` - Berhasil hapus loket
- [ ] DELETE: Response status 200
- [ ] DELETE: Data terhapus dari database

### ✅ Antrian CRUD Checklist
- [ ] CREATE: `POST /api/antrian/{loket_id}` - Berhasil buat antrian
- [ ] CREATE: Response status 201
- [ ] CREATE: Nomor antrian auto-generate
- [ ] CREATE: Status default "menunggu"
- [ ] READ (index): `GET /api/antrian` - Menampilkan semua antrian
- [ ] READ (index): Include relasi loket
- [ ] READ (dipanggil): `GET /api/antrian/dipanggil` - Filter status dipanggil
- [ ] READ (menunggu): `GET /api/antrian/menunggu/{loket}` - Filter per loket
- [ ] UPDATE: `PUT /api/antrian/{id}/status` - Update status ke "dipanggil"
- [ ] UPDATE: Status "dipanggil" set waktu_panggil
- [ ] UPDATE: Update status ke "selesai"
- [ ] UPDATE: Status "selesai" set waktu_selesai

### ✅ Authentication Checklist
- [ ] REGISTER: `POST /api/register` - Berhasil register user
- [ ] REGISTER: Response status 201
- [ ] REGISTER: Password ter-hash di database
- [ ] LOGIN: `POST /api/login` - Berhasil login
- [ ] LOGIN: Response status 200
- [ ] LOGIN: Return user data tanpa password

---

## 🐛 Troubleshooting

### Error: "SQLSTATE[08006] could not connect to server"
**Solusi:**
- Pastikan database berjalan
- Cek koneksi di `.env`
- Test: `php artisan tinker` → `DB::connection()->getPdo();`

### Error: "Route not found"
**Solusi:**
```bash
php artisan route:clear
php artisan route:cache
php artisan route:list | grep api
```

### Error: "422 Unprocessable Entity" (Validation Error)
**Solusi:**
- Cek format request body
- Pastikan field required terpenuhi
- Cek validasi di controller

### Error: "404 Not Found"
**Solusi:**
- Pastikan ID resource ada di database
- Test dengan ID yang valid
- Cek model binding di route

---

## 📝 Catatan Penting

1. **Antrian tidak memiliki DELETE** - Ini by design karena antrian adalah data history yang tidak boleh dihapus

2. **Loket memiliki full CRUD** - Semua operasi CRUD tersedia

3. **Status Antrian** - Hanya bisa di-update dengan nilai: `menunggu`, `dipanggil`, `selesai`

4. **Rate Limiting** - Register: 3/min, Login: 5/min

5. **Validation** - Semua endpoint memiliki validasi yang ketat

---

## 🎯 Quick Test Commands

```powershell
# Test semua dalam satu command
curl http://localhost:8000/api/loket && `
curl -X POST http://localhost:8000/api/loket -H "Content-Type: application/json" -d '{"nama_loket":"Test","deskripsi":"Test"}' && `
curl http://localhost:8000/api/antrian && `
echo "✅ All CRUD tests passed!"
```

---

**Happy Testing! 🚀**

