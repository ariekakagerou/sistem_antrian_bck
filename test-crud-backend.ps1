# Script untuk mengecek semua CRUD Backend
# Sistem Antrian Rumah Sakit
# Penggunaan: .\test-crud-backend.ps1

$baseUrl = "http://localhost:8000/api"
$errors = @()

Write-Host "======================================" -ForegroundColor Cyan
Write-Host "  TEST CRUD BACKEND - Sistem Antrian" -ForegroundColor Cyan
Write-Host "======================================" -ForegroundColor Cyan
Write-Host ""

# Fungsi untuk test endpoint
function Test-Endpoint {
    param(
        [string]$Method,
        [string]$Url,
        [object]$Body = $null,
        [string]$Description,
        [int]$ExpectedStatus = 200
    )
    
    Write-Host "Testing: $Description" -ForegroundColor Yellow
    Write-Host "  $Method $Url" -ForegroundColor Gray
    
    try {
        $headers = @{
            "Content-Type" = "application/json"
            "Accept" = "application/json"
        }
        
        $params = @{
            Uri = $Url
            Method = $Method
            Headers = $headers
        }
        
        if ($Body) {
            $params.Body = ($Body | ConvertTo-Json)
        }
        
        $response = Invoke-WebRequest @params -UseBasicParsing -ErrorAction Stop
        
        if ($response.StatusCode -eq $ExpectedStatus) {
            Write-Host "  ✅ SUCCESS (Status: $($response.StatusCode))" -ForegroundColor Green
            $content = $response.Content | ConvertFrom-Json
            if ($content.success) {
                Write-Host "  ✅ Response success: true" -ForegroundColor Green
            }
            return $response
        } else {
            Write-Host "  ❌ FAILED (Expected: $ExpectedStatus, Got: $($response.StatusCode))" -ForegroundColor Red
            $errors += "$Description - Status mismatch"
            return $null
        }
    } catch {
        Write-Host "  ❌ ERROR: $($_.Exception.Message)" -ForegroundColor Red
        $errors += "$Description - $($_.Exception.Message)"
        return $null
    }
    Write-Host ""
}

# ==========================================
# 1. TEST AUTHENTICATION (Register & Login)
# ==========================================
Write-Host "1. TESTING AUTHENTICATION" -ForegroundColor Magenta
Write-Host "=========================" -ForegroundColor Magenta

# Test Register
$registerBody = @{
    email_or_whatsapp = "testuser_$(Get-Random)@example.com"
    password = "Test123456"
    password_confirmation = "Test123456"
    role = "patient"
}

$registerResponse = Test-Endpoint -Method "POST" -Url "$baseUrl/register" -Body $registerBody -Description "Register User" -ExpectedStatus 201
$userEmail = $registerBody.email_or_whatsapp

# Test Login
Start-Sleep -Seconds 1
$loginBody = @{
    email_or_whatsapp = $userEmail
    password = "Test123456"
}

$loginResponse = Test-Endpoint -Method "POST" -Url "$baseUrl/login" -Body $loginBody -Description "Login User" -ExpectedStatus 200

Write-Host ""

# ==========================================
# 2. TEST CRUD LOKET
# ==========================================
Write-Host "2. TESTING CRUD LOKET" -ForegroundColor Magenta
Write-Host "=====================" -ForegroundColor Magenta

# CREATE - Create Loket
$loketBody = @{
    nama_loket = "Loket Test $(Get-Date -Format 'HH:mm:ss')"
    deskripsi = "Deskripsi loket test"
}

$createLoketResponse = Test-Endpoint -Method "POST" -Url "$baseUrl/loket" -Body $loketBody -Description "CREATE Loket" -ExpectedStatus 201
$loketId = $null
if ($createLoketResponse) {
    $loketData = $createLoketResponse.Content | ConvertFrom-Json
    if ($loketData.data.id) {
        $loketId = $loketData.data.id
        Write-Host "  📝 Loket ID: $loketId" -ForegroundColor Cyan
    }
}

# READ - Get All Loket
$getAllLoketResponse = Test-Endpoint -Method "GET" -Url "$baseUrl/loket" -Description "READ All Loket (index)" -ExpectedStatus 200

# READ - Get Single Loket (Show)
if ($loketId) {
    Test-Endpoint -Method "GET" -Url "$baseUrl/loket/$loketId" -Description "READ Single Loket (show)" -ExpectedStatus 200
    
    # UPDATE - Update Loket
    Start-Sleep -Seconds 1
    $updateLoketBody = @{
        nama_loket = "Loket Test Updated $(Get-Date -Format 'HH:mm:ss')"
        deskripsi = "Deskripsi updated"
    }
    
    Test-Endpoint -Method "PUT" -Url "$baseUrl/loket/$loketId" -Body $updateLoketBody -Description "UPDATE Loket" -ExpectedStatus 200
    
    # DELETE - Delete Loket (dilakukan di akhir agar ID masih bisa digunakan)
    # Simpan untuk dihapus nanti
}

Write-Host ""

# ==========================================
# 3. TEST CRUD ANTRIAN
# ==========================================
Write-Host "3. TESTING CRUD ANTRIAN" -ForegroundColor Magenta
Write-Host "======================" -ForegroundColor Magenta

# Pastikan ada loket untuk test antrian
if (-not $loketId) {
    # Buat loket baru jika tidak ada
    $tempLoketBody = @{
        nama_loket = "Loket Temp Antrian $(Get-Date -Format 'HH:mm:ss')"
        deskripsi = "Untuk testing antrian"
    }
    $tempLoketResponse = Test-Endpoint -Method "POST" -Url "$baseUrl/loket" -Body $tempLoketBody -Description "CREATE Loket untuk Antrian" -ExpectedStatus 201
    if ($tempLoketResponse) {
        $tempLoketData = $tempLoketResponse.Content | ConvertFrom-Json
        $loketId = $tempLoketData.data.id
    }
}

if ($loketId) {
    # CREATE - Create Antrian
    $createAntrianResponse = Test-Endpoint -Method "POST" -Url "$baseUrl/antrian/$loketId" -Description "CREATE Antrian" -ExpectedStatus 201
    $antrianId = $null
    if ($createAntrianResponse) {
        $antrianData = $createAntrianResponse.Content | ConvertFrom-Json
        if ($antrianData.data.id) {
            $antrianId = $antrianData.data.id
            Write-Host "  📝 Antrian ID: $antrianId" -ForegroundColor Cyan
            Write-Host "  📝 Nomor Antrian: $($antrianData.data.nomor_antrian)" -ForegroundColor Cyan
        }
    }
    
    # READ - Get All Antrian
    Test-Endpoint -Method "GET" -Url "$baseUrl/antrian" -Description "READ All Antrian (index)" -ExpectedStatus 200
    
    # READ - Get Antrian Dipanggil
    Test-Endpoint -Method "GET" -Url "$baseUrl/antrian/dipanggil" -Description "READ Antrian Dipanggil" -ExpectedStatus 200
    
    # READ - Get Antrian Menunggu per Loket
    Test-Endpoint -Method "GET" -Url "$baseUrl/antrian/menunggu/$loketId" -Description "READ Antrian Menunggu per Loket" -ExpectedStatus 200
    
    # UPDATE - Update Status Antrian
    if ($antrianId) {
        Start-Sleep -Seconds 1
        
        # Update status ke dipanggil
        $updateStatusBody = @{
            status = "dipanggil"
        }
        Test-Endpoint -Method "PUT" -Url "$baseUrl/antrian/$antrianId/status" -Body $updateStatusBody -Description "UPDATE Status Antrian ke 'dipanggil'" -ExpectedStatus 200
        
        Start-Sleep -Seconds 1
        
        # Update status ke selesai
        $updateStatusBody2 = @{
            status = "selesai"
        }
        Test-Endpoint -Method "PUT" -Url "$baseUrl/antrian/$antrianId/status" -Body $updateStatusBody2 -Description "UPDATE Status Antrian ke 'selesai'" -ExpectedStatus 200
    }
}

Write-Host ""

# ==========================================
# 4. CLEANUP - Delete Loket yang dibuat
# ==========================================
Write-Host "4. CLEANUP" -ForegroundColor Magenta
Write-Host "==========" -ForegroundColor Magenta

if ($loketId) {
    Test-Endpoint -Method "DELETE" -Url "$baseUrl/loket/$loketId" -Description "DELETE Loket (cleanup)" -ExpectedStatus 200
}

Write-Host ""

# ==========================================
# SUMMARY
# ==========================================
Write-Host "======================================" -ForegroundColor Cyan
Write-Host "  SUMMARY HASIL TEST" -ForegroundColor Cyan
Write-Host "======================================" -ForegroundColor Cyan

if ($errors.Count -eq 0) {
    Write-Host "✅ Semua CRUD operations berhasil!" -ForegroundColor Green
    Write-Host ""
    Write-Host "CRUD yang di-test:" -ForegroundColor Yellow
    Write-Host "  1. ✅ Authentication (Register & Login)" -ForegroundColor Green
    Write-Host "  2. ✅ Loket - CREATE" -ForegroundColor Green
    Write-Host "  3. ✅ Loket - READ (index)" -ForegroundColor Green
    Write-Host "  4. ✅ Loket - READ (show)" -ForegroundColor Green
    Write-Host "  5. ✅ Loket - UPDATE" -ForegroundColor Green
    Write-Host "  6. ✅ Loket - DELETE" -ForegroundColor Green
    Write-Host "  7. ✅ Antrian - CREATE" -ForegroundColor Green
    Write-Host "  8. ✅ Antrian - READ (index)" -ForegroundColor Green
    Write-Host "  9. ✅ Antrian - READ (dipanggil)" -ForegroundColor Green
    Write-Host " 10. ✅ Antrian - READ (menunggu per loket)" -ForegroundColor Green
    Write-Host " 11. ✅ Antrian - UPDATE (status)" -ForegroundColor Green
} else {
    Write-Host "❌ Terdapat $($errors.Count) error:" -ForegroundColor Red
    foreach ($error in $errors) {
        Write-Host "  - $error" -ForegroundColor Red
    }
}

Write-Host ""
Write-Host "Test selesai!" -ForegroundColor Cyan

