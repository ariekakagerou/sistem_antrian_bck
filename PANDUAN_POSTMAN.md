# 📬 Panduan Lengkap Testing dengan Postman

Panduan step-by-step untuk menggunakan Postman untuk testing semua CRUD backend.

---

## 📥 1. INSTALL POSTMAN

### Download & Install:
1. Buka: https://www.postman.com/downloads/
2. Pilih sesuai OS Anda (Windows/Mac/Linux)
3. Download dan install
4. Buka aplikasi Postman
5. Buat akun (gratis) - untuk sync collections

---

## 📦 2. IMPORT COLLECTION

### Step-by-step:

1. **Buka Postman**
2. **Klik "Import"** (kiri atas, atau tekan `Ctrl+O`)
3. **Pilih tab "File"**
4. **Pilih file:** `Sistem_Antrian_RS.postman_collection.json`
5. **Klik "Import"**
6. Collection akan muncul di sidebar kiri

---

## ⚙️ 3. SETUP ENVIRONMENT

### A. Buat Environment Baru:

1. Klik **"Environments"** di sidebar kiri (atau tekan `Ctrl+E`)
2. Klik **"+"** atau **"Create Environment"**
3. Isi:
   - **Name**: `Sistem Antrian RS - Local`

### B. Setup Variables:

Tambahkan variabel berikut:

| Variable | Initial Value | Current Value |
|----------|--------------|---------------|
| `base_url` | `http://localhost:8000` | `http://localhost:8000` |
| `loket_id` | `1` | `1` |
| `antrian_id` | `1` | `1` |
| `user_email` | `` | `` |

### C. Save Environment:

1. Klik **"Save"**
2. Environment akan muncul di dropdown kanan atas
3. **Pilih environment** yang baru dibuat

---

## 🚀 4. CARA TESTING

### ⚠️ IMPORTANT: Pastikan Server Berjalan!

```bash
php artisan serve
```

Server harus berjalan di `http://localhost:8000`

---

### 🔐 STEP 1: TEST AUTHENTICATION

#### A. Register User

1. Buka folder **"Authentication"** di collection
2. Klik **"Register User"**
3. Klik **"Send"** (atau tekan `Ctrl+Enter`)
4. **Cek Response:**
   - Status: `201 Created`
   - Body: JSON dengan `"success": true`
   - `user_email` akan otomatis tersimpan di environment

**Expected Response:**
```json
{
  "success": true,
  "message": "Registrasi berhasil",
  "data": {
    "id": 1,
    "username": "testuser_123",
    "email": "testuser_123@example.com",
    "role": "patient"
  }
}
```

#### B. Login

1. Klik **"Login"** di folder Authentication
2. Email akan otomatis terisi dari variable `{{user_email}}`
3. Klik **"Send"**
4. **Cek Response:**
   - Status: `200 OK`
   - Body: JSON dengan user data

---

### 🏥 STEP 2: TEST LOKET CRUD

#### A. CREATE Loket

1. Buka folder **"Loket CRUD"**
2. Klik **"CREATE - Create Loket"**
3. Body sudah terisi dengan contoh data
4. Klik **"Send"**
5. **Cek Response:**
   - Status: `201 Created`
   - Body: JSON dengan `loket_id` yang baru
   - `loket_id` akan otomatis tersimpan di environment

**Request Body (bisa edit):**
```json
{
    "nama_loket": "Loket Test 1234567890",
    "deskripsi": "Deskripsi loket untuk testing"
}
```

#### B. READ All Loket (Index)

1. Klik **"READ - Get All Loket (Index)"**
2. Klik **"Send"**
3. **Cek Response:**
   - Status: `200 OK`
   - Body: Array of loket

#### C. READ Single Loket (Show)

1. Klik **"READ - Get Single Loket (Show)"**
2. `{{loket_id}}` akan otomatis terisi dari environment
3. Klik **"Send"**
4. **Cek Response:**
   - Status: `200 OK`
   - Body: Single loket object

#### D. UPDATE Loket

1. Klik **"UPDATE - Update Loket"**
2. Edit body jika perlu
3. Klik **"Send"**
4. **Cek Response:**
   - Status: `200 OK`
   - Body: Updated loket data

**Request Body:**
```json
{
    "nama_loket": "Loket Updated 1234567890",
    "deskripsi": "Deskripsi updated"
}
```

#### E. DELETE Loket

1. Klik **"DELETE - Delete Loket"**
2. Klik **"Send"**
3. **Cek Response:**
   - Status: `200 OK`
   - Body: `{"success": true, "message": "Loket berhasil dihapus"}`

---

### 🎫 STEP 3: TEST ANTRIAN CRUD

**Catatan:** Sebelum test antrian, pastikan ada loket yang tersedia. Jika sudah DELETE loket, buat lagi dulu.

#### A. CREATE Antrian

1. Buka folder **"Antrian CRUD"**
2. Klik **"CREATE - Create Antrian"**
3. Pastikan `{{loket_id}}` ada di URL
4. Klik **"Send"**
5. **Cek Response:**
   - Status: `201 Created`
   - Body: JSON dengan `antrian_id` dan `nomor_antrian`
   - `antrian_id` akan otomatis tersimpan

#### B. READ All Antrian

1. Klik **"READ - Get All Antrian (Index)"**
2. Klik **"Send"**
3. **Cek Response:**
   - Status: `200 OK`
   - Body: Array of antrian dengan relasi loket

#### C. READ Antrian Dipanggil

1. Klik **"READ - Get Antrian Dipanggil"**
2. Klik **"Send"**
3. **Cek Response:**
   - Status: `200 OK`
   - Body: Array antrian dengan status "dipanggil"

#### D. READ Antrian Menunggu per Loket

1. Klik **"READ - Get Antrian Menunggu per Loket"**
2. Pastikan `{{loket_id}}` ada di URL
3. Klik **"Send"**
4. **Cek Response:**
   - Status: `200 OK`
   - Body: Array antrian dengan status "menunggu"

#### E. UPDATE Status Antrian (Dipanggil)

1. Klik **"UPDATE - Update Status Antrian (Dipanggil)"**
2. Pastikan `{{antrian_id}}` ada di URL
3. Klik **"Send"**
4. **Cek Response:**
   - Status: `200 OK`
   - Body: Updated antrian dengan status "dipanggil" dan `waktu_panggil`

#### F. UPDATE Status Antrian (Selesai)

1. Klik **"UPDATE - Update Status Antrian (Selesai)"**
2. Klik **"Send"**
3. **Cek Response:**
   - Status: `200 OK`
   - Body: Updated antrian dengan status "selesai" dan `waktu_selesai`

---

## 🎯 5. FEATURES POSTMAN

### A. Variables

Postman menggunakan `{{variable_name}}` untuk variables:

- `{{base_url}}` - Base URL API
- `{{loket_id}}` - ID loket (auto-update setelah create)
- `{{antrian_id}}` - ID antrian (auto-update setelah create)
- `{{user_email}}` - Email user (auto-update setelah register)

### B. Auto-Save Responses

Setelah request berhasil, ID akan otomatis tersimpan di environment untuk request berikutnya.

### C. Test Scripts

Beberapa request sudah memiliki test scripts yang akan:
- Auto-save ID ke environment
- Log success message di console

**Lihat Console:**
- Bottom bar → **Console** tab
- Akan menampilkan log dari test scripts

### D. History

Postman menyimpan history semua requests:
- Klik **History** di sidebar
- Bisa rerun request sebelumnya

### E. Collections Runner

Bisa run semua requests sekaligus:

1. Klik **"..."** di collection
2. Pilih **"Run collection"**
3. Klik **"Run Sistem Antrian RS - CRUD API"**
4. Akan run semua requests secara berurutan

---

## 🔍 6. TROUBLESHOOTING

### Error: "Could not get any response"

**Solusi:**
- Pastikan server Laravel berjalan: `php artisan serve`
- Cek `base_url` di environment
- Pastikan URL benar: `http://localhost:8000`

### Error: "422 Unprocessable Entity"

**Solusi:**
- Cek request body format (harus valid JSON)
- Pastikan semua required fields terisi
- Cek Content-Type header: `application/json`

### Error: "404 Not Found"

**Solusi:**
- Pastikan route ada: `php artisan route:list | grep api`
- Cek `base_url` di environment
- Pastikan endpoint path benar

### Variables Tidak Update

**Solusi:**
- Pastikan environment dipilih di dropdown
- Cek test scripts di request (tab "Tests")
- Manual update: Edit environment → Update variable

### Rate Limiting Error

**Solusi:**
- Register: Max 3 requests per minute
- Login: Max 5 requests per minute
- Tunggu 1 menit atau ganti email/user

---

## 💡 7. TIPS & TRICKS

### A. Duplicate Request

1. Right-click request
2. Pilih **"Duplicate"**
3. Edit sesuai kebutuhan

### B. Save Response

1. Setelah request
2. Klik **"Save Response"**
3. Save sebagai example

### C. Generate Code

1. Klik **"Code"** (di bawah "Send")
2. Pilih language (cURL, JavaScript, PHP, dll)
3. Copy code untuk digunakan di aplikasi

### D. Share Collection

1. Klik **"..."** di collection
2. Pilih **"Share collection"**
3. Bisa export sebagai file atau share via link

### E. Pre-request Scripts

Bisa tambahkan scripts yang run sebelum request:
- Generate random data
- Set dynamic variables
- dll

---

## 📋 8. CHECKLIST TESTING

Gunakan checklist ini untuk memastikan semua CRUD ter-test:

### Authentication ✅
- [ ] Register User
- [ ] Login

### Loket CRUD ✅
- [ ] CREATE Loket
- [ ] READ All Loket
- [ ] READ Single Loket
- [ ] UPDATE Loket
- [ ] DELETE Loket

### Antrian CRUD ✅
- [ ] CREATE Antrian
- [ ] READ All Antrian
- [ ] READ Antrian Dipanggil
- [ ] READ Antrian Menunggu
- [ ] UPDATE Status ke "dipanggil"
- [ ] UPDATE Status ke "selesai"

---

## 🚀 QUICK START

### Minimal Testing (5 Menit):

```
1. Import Collection
2. Setup Environment (base_url: http://localhost:8000)
3. Authentication → Register → Send
4. Loket CRUD → CREATE → Send
5. Loket CRUD → READ (index) → Send
6. Antrian CRUD → CREATE → Send
7. Antrian CRUD → READ (index) → Send
```

**Selesai! ✅**

---

## 📚 File Terkait

- `Sistem_Antrian_RS.postman_collection.json` - Collection file
- `PANDUAN_TOOLS_TESTING.md` - Panduan semua tools
- `PANDUAN_CEK_CRUD.md` - Panduan manual testing

---

**Happy Testing dengan Postman! 🚀**

