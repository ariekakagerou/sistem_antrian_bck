#!/bin/bash

# Script untuk mengecek semua CRUD Backend
# Sistem Antrian Rumah Sakit
# Penggunaan: chmod +x test-crud-backend.sh && ./test-crud-backend.sh

BASE_URL="http://localhost:8000/api"
ERRORS=()

echo "======================================"
echo "  TEST CRUD BACKEND - Sistem Antrian"
echo "======================================"
echo ""

# Fungsi untuk test endpoint
test_endpoint() {
    local method=$1
    local url=$2
    local body=$3
    local description=$4
    local expected_status=${5:-200}
    
    echo "Testing: $description"
    echo "  $method $url"
    
    if [ -n "$body" ]; then
        response=$(curl -s -w "\n%{http_code}" -X "$method" "$url" \
            -H "Content-Type: application/json" \
            -H "Accept: application/json" \
            -d "$body")
    else
        response=$(curl -s -w "\n%{http_code}" -X "$method" "$url" \
            -H "Content-Type: application/json" \
            -H "Accept: application/json")
    fi
    
    http_code=$(echo "$response" | tail -n1)
    body_response=$(echo "$response" | sed '$d')
    
    if [ "$http_code" -eq "$expected_status" ]; then
        echo "  ✅ SUCCESS (Status: $http_code)"
        # Check if response has success field
        if echo "$body_response" | grep -q '"success":true'; then
            echo "  ✅ Response success: true"
        fi
        echo "$body_response"
        return 0
    else
        echo "  ❌ FAILED (Expected: $expected_status, Got: $http_code)"
        ERRORS+=("$description - Status mismatch")
        return 1
    fi
    echo ""
}

# ==========================================
# 1. TEST AUTHENTICATION (Register & Login)
# ==========================================
echo "1. TESTING AUTHENTICATION"
echo "========================="

# Generate random email
RANDOM_EMAIL="testuser_$(date +%s)@example.com"

# Test Register
REGISTER_BODY="{\"email_or_whatsapp\":\"$RANDOM_EMAIL\",\"password\":\"Test123456\",\"password_confirmation\":\"Test123456\",\"role\":\"patient\"}"

if test_endpoint "POST" "$BASE_URL/register" "$REGISTER_BODY" "Register User" 201; then
    USER_EMAIL="$RANDOM_EMAIL"
fi

# Test Login
sleep 1
LOGIN_BODY="{\"email_or_whatsapp\":\"$USER_EMAIL\",\"password\":\"Test123456\"}"

test_endpoint "POST" "$BASE_URL/login" "$LOGIN_BODY" "Login User" 200

echo ""

# ==========================================
# 2. TEST CRUD LOKET
# ==========================================
echo "2. TESTING CRUD LOKET"
echo "====================="

# CREATE - Create Loket
TIMESTAMP=$(date '+%H:%M:%S')
LOKET_BODY="{\"nama_loket\":\"Loket Test $TIMESTAMP\",\"deskripsi\":\"Deskripsi loket test\"}"

LOKET_RESPONSE=$(test_endpoint "POST" "$BASE_URL/loket" "$LOKET_BODY" "CREATE Loket" 201)
LOKET_ID=$(echo "$LOKET_RESPONSE" | grep -o '"id":[0-9]*' | head -1 | cut -d: -f2)

if [ -n "$LOKET_ID" ]; then
    echo "  📝 Loket ID: $LOKET_ID"
fi

# READ - Get All Loket
test_endpoint "GET" "$BASE_URL/loket" "" "READ All Loket (index)" 200

# READ - Get Single Loket (Show)
if [ -n "$LOKET_ID" ]; then
    test_endpoint "GET" "$BASE_URL/loket/$LOKET_ID" "" "READ Single Loket (show)" 200
    
    # UPDATE - Update Loket
    sleep 1
    UPDATE_TIMESTAMP=$(date '+%H:%M:%S')
    UPDATE_LOKET_BODY="{\"nama_loket\":\"Loket Test Updated $UPDATE_TIMESTAMP\",\"deskripsi\":\"Deskripsi updated\"}"
    
    test_endpoint "PUT" "$BASE_URL/loket/$LOKET_ID" "$UPDATE_LOKET_BODY" "UPDATE Loket" 200
fi

echo ""

# ==========================================
# 3. TEST CRUD ANTRIAN
# ==========================================
echo "3. TESTING CRUD ANTRIAN"
echo "======================"

# Pastikan ada loket untuk test antrian
if [ -z "$LOKET_ID" ]; then
    # Buat loket baru jika tidak ada
    TIMESTAMP=$(date '+%H:%M:%S')
    TEMP_LOKET_BODY="{\"nama_loket\":\"Loket Temp Antrian $TIMESTAMP\",\"deskripsi\":\"Untuk testing antrian\"}"
    TEMP_LOKET_RESPONSE=$(test_endpoint "POST" "$BASE_URL/loket" "$TEMP_LOKET_BODY" "CREATE Loket untuk Antrian" 201)
    LOKET_ID=$(echo "$TEMP_LOKET_RESPONSE" | grep -o '"id":[0-9]*' | head -1 | cut -d: -f2)
fi

if [ -n "$LOKET_ID" ]; then
    # CREATE - Create Antrian
    ANTRIAN_RESPONSE=$(test_endpoint "POST" "$BASE_URL/antrian/$LOKET_ID" "" "CREATE Antrian" 201)
    ANTRIAN_ID=$(echo "$ANTRIAN_RESPONSE" | grep -o '"id":[0-9]*' | head -1 | cut -d: -f2)
    
    if [ -n "$ANTRIAN_ID" ]; then
        echo "  📝 Antrian ID: $ANTRIAN_ID"
    fi
    
    # READ - Get All Antrian
    test_endpoint "GET" "$BASE_URL/antrian" "" "READ All Antrian (index)" 200
    
    # READ - Get Antrian Dipanggil
    test_endpoint "GET" "$BASE_URL/antrian/dipanggil" "" "READ Antrian Dipanggil" 200
    
    # READ - Get Antrian Menunggu per Loket
    test_endpoint "GET" "$BASE_URL/antrian/menunggu/$LOKET_ID" "" "READ Antrian Menunggu per Loket" 200
    
    # UPDATE - Update Status Antrian
    if [ -n "$ANTRIAN_ID" ]; then
        sleep 1
        
        # Update status ke dipanggil
        UPDATE_STATUS_BODY="{\"status\":\"dipanggil\"}"
        test_endpoint "PUT" "$BASE_URL/antrian/$ANTRIAN_ID/status" "$UPDATE_STATUS_BODY" "UPDATE Status Antrian ke 'dipanggil'" 200
        
        sleep 1
        
        # Update status ke selesai
        UPDATE_STATUS_BODY2="{\"status\":\"selesai\"}"
        test_endpoint "PUT" "$BASE_URL/antrian/$ANTRIAN_ID/status" "$UPDATE_STATUS_BODY2" "UPDATE Status Antrian ke 'selesai'" 200
    fi
fi

echo ""

# ==========================================
# 4. CLEANUP - Delete Loket yang dibuat
# ==========================================
echo "4. CLEANUP"
echo "=========="

if [ -n "$LOKET_ID" ]; then
    test_endpoint "DELETE" "$BASE_URL/loket/$LOKET_ID" "" "DELETE Loket (cleanup)" 200
fi

echo ""

# ==========================================
# SUMMARY
# ==========================================
echo "======================================"
echo "  SUMMARY HASIL TEST"
echo "======================================"

if [ ${#ERRORS[@]} -eq 0 ]; then
    echo "✅ Semua CRUD operations berhasil!"
    echo ""
    echo "CRUD yang di-test:"
    echo "  1. ✅ Authentication (Register & Login)"
    echo "  2. ✅ Loket - CREATE"
    echo "  3. ✅ Loket - READ (index)"
    echo "  4. ✅ Loket - READ (show)"
    echo "  5. ✅ Loket - UPDATE"
    echo "  6. ✅ Loket - DELETE"
    echo "  7. ✅ Antrian - CREATE"
    echo "  8. ✅ Antrian - READ (index)"
    echo "  9. ✅ Antrian - READ (dipanggil)"
    echo " 10. ✅ Antrian - READ (menunggu per loket)"
    echo " 11. ✅ Antrian - UPDATE (status)"
else
    echo "❌ Terdapat ${#ERRORS[@]} error:"
    for error in "${ERRORS[@]}"; do
        echo "  - $error"
    done
fi

echo ""
echo "Test selesai!"

