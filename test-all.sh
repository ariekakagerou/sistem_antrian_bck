#!/bin/bash

echo "🧪 Running Comprehensive Tests..."
echo ""

# Colors
GREEN='\033[0;32m'
RED='\033[0;31m'
NC='\033[0m'

PASSED=0
FAILED=0

# Test 1: Server Health Check
echo "Test 1: Server Health Check"
if curl -s http://localhost:8000/healthz | grep -q "ok"; then
    echo -e "${GREEN}✅ PASSED${NC}"
    ((PASSED++))
else
    echo -e "${RED}❌ FAILED${NC}"
    ((FAILED++))
fi
echo ""

# Test 2: Database Connection
echo "Test 2: Database Connection"
DB_RESULT=$(php artisan tinker --execute="try { DB::connection()->getPdo(); echo 'OK'; } catch(Exception \$e) { echo 'FAIL'; }" 2>/dev/null)
if echo "$DB_RESULT" | grep -q "OK"; then
    echo -e "${GREEN}✅ PASSED${NC}"
    ((PASSED++))
else
    echo -e "${RED}❌ FAILED${NC}"
    ((FAILED++))
fi
echo ""

# Test 3: Routes
echo "Test 3: Routes Registration"
ROUTE_COUNT=$(php artisan route:list 2>/dev/null | wc -l)
if [ $ROUTE_COUNT -gt 10 ]; then
    echo -e "${GREEN}✅ PASSED ($ROUTE_COUNT routes)${NC}"
    ((PASSED++))
else
    echo -e "${RED}❌ FAILED${NC}"
    ((FAILED++))
fi
echo ""

# Test 4: API Endpoints
echo "Test 4: API Endpoints"
API_RESPONSE=$(curl -s http://localhost:8000/api/loket 2>/dev/null)
if [ ! -z "$API_RESPONSE" ]; then
    echo -e "${GREEN}✅ PASSED${NC}"
    ((PASSED++))
else
    echo -e "${RED}❌ FAILED${NC}"
    ((FAILED++))
fi
echo ""

# Test 5: Frontend Pages
echo "Test 5: Frontend Pages"
PAGE_RESPONSE=$(curl -s -o /dev/null -w "%{http_code}" http://localhost:8000/)
if [ "$PAGE_RESPONSE" = "200" ]; then
    echo -e "${GREEN}✅ PASSED${NC}"
    ((PASSED++))
else
    echo -e "${RED}❌ FAILED (HTTP $PAGE_RESPONSE)${NC}"
    ((FAILED++))
fi
echo ""

# Test 6: Assets
echo "Test 6: Frontend Assets"
if [ -d "public/js" ] && [ -d "public/css" ]; then
    echo -e "${GREEN}✅ PASSED${NC}"
    ((PASSED++))
else
    echo -e "${RED}❌ FAILED${NC}"
    ((FAILED++))
fi
echo ""

# Summary
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━"
echo "📊 Test Summary:"
echo "   ✅ Passed: $PASSED"
echo "   ❌ Failed: $FAILED"
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━"

if [ $FAILED -eq 0 ]; then
    echo -e "${GREEN}🎉 All tests passed!${NC}"
    exit 0
else
    echo -e "${RED}⚠️  Some tests failed${NC}"
    exit 1
fi

