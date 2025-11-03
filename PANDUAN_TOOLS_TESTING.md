# 🛠️ Panduan Tools untuk Testing CRUD Backend

Panduan lengkap untuk testing CRUD backend menggunakan berbagai tools: **Postman**, **Swagger**, **Insomnia**, **HTTPie**, dan lainnya.

---

## 📦 1. POSTMAN (Recommended) ⭐

### ✅ Kelebihan:
- UI yang user-friendly
- Support environment variables
- Bisa save & share collections
- Auto-test scripts
- History requests

### 📥 Cara Install & Setup:

#### A. Install Postman
1. Download dari: https://www.postman.com/downloads/
2. Install dan buka aplikasi
3. Buat akun (gratis) untuk sync collections

#### B. Import Collection
1. Buka Postman
2. Klik **Import** (kiri atas)
3. Pilih file: `Sistem_Antrian_RS.postman_collection.json`
4. Klik **Import**

#### C. Setup Environment
1. Klik **Environments** di sidebar kiri
2. Klik **+** untuk buat environment baru
3. Isi variabel:
   - **base_url**: `http://localhost:8000`
   - **loket_id**: `1` (akan auto-update setelah create)
   - **antrian_id**: `1` (akan auto-update setelah create)
   - **user_email**: `` (akan auto-update setelah register)
4. Klik **Save**
5. Pilih environment yang baru dibuat di dropdown kanan atas

#### D. Cara Testing:
1. Pastikan server Laravel berjalan:
   ```bash
   php artisan serve
   ```

2. Buka Postman
3. Pilih folder **Authentication** → **Register User**
4. Klik **Send**
5. Lihat response - jika berhasil (201), ID akan otomatis tersimpan
6. Test endpoint lainnya dengan urutan:
   - Authentication → Register
   - Authentication → Login
   - Loket CRUD → CREATE
   - Loket CRUD → READ (index)
   - Loket CRUD → READ (show)
   - Loket CRUD → UPDATE
   - Loket CRUD → DELETE
   - Antrian CRUD → CREATE
   - Antrian CRUD → READ (index)
   - Antrian CRUD → UPDATE status

### 🎯 Quick Start Postman:
```
1. File → Import → Pilih "Sistem_Antrian_RS.postman_collection.json"
2. Setup Environment (base_url: http://localhost:8000)
3. Authentication → Register User → Send
4. Loket CRUD → CREATE - Create Loket → Send
5. Antrian CRUD → CREATE - Create Antrian → Send
```

---

## 📘 2. SWAGGER / OPENAPI

### ✅ Kelebihan:
- Auto-generate documentation
- Interactive API documentation
- Code generation untuk client
- Browser-based testing

### 📥 Setup Swagger untuk Laravel:

#### A. Install Package
```bash
composer require darkaonline/l5-swagger
```

#### B. Publish Config
```bash
php artisan vendor:publish --provider "L5Swagger\L5SwaggerServiceProvider"
```

#### C. Install UI (Optional)
```bash
composer require darkaonline/l5-swagger-ui
```

#### D. Setup Routes (Alternatif - Manual Documentation)
Jika tidak ingin install package, bisa buat dokumentasi manual:

**Buat file:** `public/api-docs.html`
```html
<!DOCTYPE html>
<html>
<head>
    <title>API Documentation - Sistem Antrian RS</title>
    <link rel="stylesheet" type="text/css" href="https://unpkg.com/swagger-ui-dist@4.15.5/swagger-ui.css" />
    <style>
        html { box-sizing: border-box; overflow: -moz-scrollbars-vertical; overflow-y: scroll; }
        *, *:before, *:after { box-sizing: inherit; }
        body { margin:0; background: #fafafa; }
    </style>
</head>
<body>
    <div id="swagger-ui"></div>
    <script src="https://unpkg.com/swagger-ui-dist@4.15.5/swagger-ui-bundle.js"></script>
    <script>
        window.onload = function() {
            const ui = SwaggerUIBundle({
                url: "/api/openapi.json",
                dom_id: '#swagger-ui',
                presets: [
                    SwaggerUIBundle.presets.apis,
                    SwaggerUIBundle.presets.standalone
                ],
                layout: "BaseLayout"
            });
        };
    </script>
</head>
</html>
```

**Atau gunakan Swagger Editor Online:**
1. Buka: https://editor.swagger.io/
2. Copy OpenAPI spec (akan dibuat di bawah)
3. Paste dan lihat dokumentasi interaktif

### 📝 OpenAPI Specification
Buat file `openapi.json` untuk dokumentasi API:

```json
{
  "openapi": "3.0.0",
  "info": {
    "title": "Sistem Antrian RS API",
    "version": "1.0.0",
    "description": "API untuk Sistem Antrian Rumah Sakit"
  },
  "servers": [
    {
      "url": "http://localhost:8000/api",
      "description": "Local development server"
    }
  ],
  "paths": {
    "/loket": {
      "get": {
        "summary": "List semua loket",
        "responses": {
          "200": {
            "description": "Success",
            "content": {
              "application/json": {
                "schema": {
                  "type": "object",
                  "properties": {
                    "success": {"type": "boolean"},
                    "data": {
                      "type": "array",
                      "items": {"$ref": "#/components/schemas/Loket"}
                    }
                  }
                }
              }
            }
          }
        }
      },
      "post": {
        "summary": "Create loket baru",
        "requestBody": {
          "required": true,
          "content": {
            "application/json": {
              "schema": {
                "type": "object",
                "properties": {
                  "nama_loket": {"type": "string"},
                  "deskripsi": {"type": "string"}
                },
                "required": ["nama_loket"]
              }
            }
          }
        },
        "responses": {
          "201": {"description": "Created"}
        }
      }
    }
  }
}
```

**Akses Swagger UI:**
```
http://localhost:8000/api-docs
```

---

## 🌐 3. INSOMNIA

### ✅ Kelebihan:
- UI yang clean
- Bisa import dari Postman
- Built-in code generation
- Free & open source

### 📥 Cara Setup:

1. **Download:** https://insomnia.rest/download
2. **Install** aplikasi
3. **Import Postman Collection:**
   - File → Import Data → From File
   - Pilih `Sistem_Antrian_RS.postman_collection.json`
4. **Setup Environment:**
   - Klik Environment (kiri bawah)
   - Buat environment baru
   - Set variable `base_url` = `http://localhost:8000`
5. **Testing sama seperti Postman**

---

## 💻 4. HTTPIE

### ✅ Kelebihan:
- Command-line friendly
- Syntax yang simpel
- Auto-format JSON response
- Great untuk automation

### 📥 Install:
```bash
# Windows (via pip)
pip install httpie

# atau via Chocolatey
choco install httpie

# Linux/Mac
sudo apt install httpie  # Linux
brew install httpie      # Mac
```

### 🚀 Contoh Penggunaan:

#### Create Loket
```bash
http POST http://localhost:8000/api/loket \
  nama_loket="Loket Test" \
  deskripsi="Deskripsi test"
```

#### Get All Loket
```bash
http GET http://localhost:8000/api/loket
```

#### Update Loket
```bash
http PUT http://localhost:8000/api/loket/1 \
  nama_loket="Loket Updated" \
  deskripsi="Deskripsi updated"
```

#### Delete Loket
```bash
http DELETE http://localhost:8000/api/loket/1
```

#### Create Antrian
```bash
http POST http://localhost:8000/api/antrian/1
```

#### Update Status Antrian
```bash
http PUT http://localhost:8000/api/antrian/1/status \
  status=dipanggil
```

---

## 🔧 5. cURL (Terminal/Command Line)

### ✅ Kelebihan:
- Built-in di semua OS
- Tidak perlu install
- Powerful untuk scripting

### 🚀 Contoh Penggunaan:

**Windows PowerShell:**
```powershell
# Create Loket
curl -X POST http://localhost:8000/api/loket `
  -H "Content-Type: application/json" `
  -d '{"nama_loket":"Loket Test","deskripsi":"Test"}'

# Get All Loket
curl -X GET http://localhost:8000/api/loket

# Update Loket
curl -X PUT http://localhost:8000/api/loket/1 `
  -H "Content-Type: application/json" `
  -d '{"nama_loket":"Loket Updated","deskripsi":"Updated"}'

# Delete Loket
curl -X DELETE http://localhost:8000/api/loket/1
```

**Linux/Mac:**
```bash
# Create Loket
curl -X POST http://localhost:8000/api/loket \
  -H "Content-Type: application/json" \
  -d '{"nama_loket":"Loket Test","deskripsi":"Test"}'

# Get All Loket
curl -X GET http://localhost:8000/api/loket

# Update Loket
curl -X PUT http://localhost:8000/api/loket/1 \
  -H "Content-Type: application/json" \
  -d '{"nama_loket":"Loket Updated","deskripsi":"Updated"}'

# Delete Loket
curl -X DELETE http://localhost:8000/api/loket/1
```

**Lebih lengkap:** Lihat file `PANDUAN_CEK_CRUD.md`

---

## 🌍 6. BROWSER (Chrome DevTools / Firefox DevTools)

### ✅ Kelebihan:
- Tidak perlu install
- Built-in di browser
- Bisa lihat Network requests

### 🚀 Cara Testing:

#### A. GET Requests
Buka di browser:
```
http://localhost:8000/api/loket
http://localhost:8000/api/antrian
http://localhost:8000/api/antrian/dipanggil
```

#### B. POST/PUT/DELETE dengan Browser Extension
Install extension:
- **Talend API Tester** (Chrome)
- **REST Client** (Firefox)
- **RestMan** (Chrome)

Atau gunakan **Fetch API** di Console:
```javascript
// GET
fetch('http://localhost:8000/api/loket')
  .then(r => r.json())
  .then(console.log);

// POST
fetch('http://localhost:8000/api/loket', {
  method: 'POST',
  headers: {'Content-Type': 'application/json'},
  body: JSON.stringify({
    nama_loket: 'Loket Test',
    deskripsi: 'Test'
  })
})
  .then(r => r.json())
  .then(console.log);
```

---

## 📱 7. MOBILE APPS

### REST Client Apps:
- **REST Client** (Android)
- **Insomnia** (iOS/Android)
- **Postman Mobile** (iOS/Android)

---

## 🔄 8. LARAVEL TESTING (PHPUnit)

### ✅ Kelebihan:
- Automated testing
- CI/CD friendly
- Part of Laravel ecosystem

### 🚀 Contoh Test:

**Buat file:** `tests/Feature/ApiCrudTest.php`
```php
<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Loket;
use App\Models\Antrian;

class ApiCrudTest extends TestCase
{
    public function test_create_loket(): void
    {
        $response = $this->postJson('/api/loket', [
            'nama_loket' => 'Loket Test',
            'deskripsi' => 'Test deskripsi'
        ]);

        $response->assertStatus(201)
            ->assertJson(['success' => true]);
    }

    public function test_get_all_loket(): void
    {
        $response = $this->getJson('/api/loket');

        $response->assertStatus(200)
            ->assertJson(['success' => true]);
    }

    public function test_update_loket(): void
    {
        $loket = Loket::factory()->create();

        $response = $this->putJson("/api/loket/{$loket->id}", [
            'nama_loket' => 'Loket Updated',
            'deskripsi' => 'Updated'
        ]);

        $response->assertStatus(200)
            ->assertJson(['success' => true]);
    }

    public function test_delete_loket(): void
    {
        $loket = Loket::factory()->create();

        $response = $this->deleteJson("/api/loket/{$loket->id}");

        $response->assertStatus(200)
            ->assertJson(['success' => true]);
    }

    public function test_create_antrian(): void
    {
        $loket = Loket::factory()->create();

        $response = $this->postJson("/api/antrian/{$loket->id}");

        $response->assertStatus(201)
            ->assertJson(['success' => true]);
    }
}
```

**Jalankan test:**
```bash
php artisan test
# atau
php artisan test --filter ApiCrudTest
```

---

## 📊 COMPARISON TABLE

| Tool | Platform | Free | Learning Curve | Best For |
|------|----------|------|----------------|----------|
| **Postman** | Desktop/Web/Mobile | ✅ (Free tier) | Easy | UI Testing, Sharing Collections |
| **Swagger** | Browser | ✅ | Medium | Documentation, Auto-docs |
| **Insomnia** | Desktop | ✅ | Easy | Clean UI, Similar to Postman |
| **HTTPie** | CLI | ✅ | Easy | CLI Testing, Automation |
| **cURL** | CLI | ✅ | Medium | Scripting, Quick Tests |
| **Browser** | Browser | ✅ | Easy | Quick GET tests |
| **PHPUnit** | CLI | ✅ | Medium | Automated Testing |

---

## 🎯 RECOMMENDATION

### Untuk Testing Manual:
1. **Postman** ⭐ (Recommended)
   - Paling user-friendly
   - Collection sudah tersedia
   - Environment variables
   - Auto-save responses

### Untuk Dokumentasi:
1. **Swagger** ⭐
   - Auto-generate docs
   - Interactive testing
   - Professional documentation

### Untuk CLI/Automation:
1. **HTTPie** ⭐
   - Syntax simpel
   - Auto-format JSON
   - Great untuk scripts

### Untuk Automated Testing:
1. **PHPUnit** ⭐
   - Laravel built-in
   - CI/CD friendly
   - Automated test suite

---

## 🚀 Quick Start (Recommended)

### Option 1: Postman (Paling Mudah)
```
1. Download & Install Postman
2. Import: Sistem_Antrian_RS.postman_collection.json
3. Setup Environment (base_url: http://localhost:8000)
4. Start testing!
```

### Option 2: HTTPie (Command Line)
```bash
# Install
pip install httpie

# Test
http GET http://localhost:8000/api/loket
http POST http://localhost:8000/api/loket nama_loket="Test" deskripsi="Test"
```

### Option 3: Script (Otomatis)
```powershell
# Windows
.\test-crud-backend.ps1

# Linux/Mac
./test-crud-backend.sh
```

---

## 📚 File Terkait

- `Sistem_Antrian_RS.postman_collection.json` - Postman Collection
- `PANDUAN_CEK_CRUD.md` - Panduan lengkap manual testing
- `test-crud-backend.ps1` - Script otomatis (Windows)
- `test-crud-backend.sh` - Script otomatis (Linux/Mac)
- `RINGKASAN_CRUD.md` - Ringkasan semua CRUD operations

---

**Happy Testing! 🚀**

Pilih tool yang sesuai dengan kebutuhan Anda!

