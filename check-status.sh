#!/bin/bash

echo "🔍 Checking Backend & Frontend Status..."
echo ""

# Colors
GREEN='\033[0;32m'
RED='\033[0;31m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# Check if server is running
echo "1. Checking Server Status..."
if curl -s http://localhost:8000/healthz 2>/dev/null | grep -q "ok"; then
    echo -e "   ${GREEN}✅ Server is running${NC}"
else
    echo -e "   ${RED}❌ Server is NOT running${NC}"
    echo "   💡 Start server with: php artisan serve"
fi

# Check database connection
echo ""
echo "2. Checking Database Connection..."
DB_TEST=$(php artisan tinker --execute="try { DB::connection()->getPdo(); echo 'OK'; } catch(Exception \$e) { echo 'FAIL'; }" 2>/dev/null)
if echo "$DB_TEST" | grep -q "OK"; then
    echo -e "   ${GREEN}✅ Database connection OK${NC}"
else
    echo -e "   ${RED}❌ Database connection FAILED${NC}"
    echo "   💡 Check your .env file DB_CONNECTION settings"
fi

# Check routes
echo ""
echo "3. Checking Routes..."
ROUTE_COUNT=$(php artisan route:list 2>/dev/null | wc -l)
if [ $ROUTE_COUNT -gt 10 ]; then
    echo -e "   ${GREEN}✅ Routes loaded ($ROUTE_COUNT routes)${NC}"
else
    echo -e "   ${RED}❌ Routes not loaded properly${NC}"
fi

# Check assets
echo ""
echo "4. Checking Frontend Assets..."
if [ -d "public/js" ] && [ -d "public/css" ]; then
    echo -e "   ${GREEN}✅ Assets directory exists${NC}"
else
    echo -e "   ${YELLOW}⚠️  Assets directory missing${NC}"
    echo "   💡 Build assets with: npm run build"
fi

# Check logs for errors
echo ""
echo "5. Checking Recent Errors..."
if [ -f "storage/logs/laravel.log" ]; then
    ERROR_COUNT=$(tail -n 100 storage/logs/laravel.log 2>/dev/null | grep -i "error\|exception" | wc -l)
    if [ $ERROR_COUNT -eq 0 ]; then
        echo -e "   ${GREEN}✅ No recent errors${NC}"
    else
        echo -e "   ${YELLOW}⚠️  Found $ERROR_COUNT recent errors${NC}"
        echo "   💡 Check: tail -f storage/logs/laravel.log"
    fi
else
    echo -e "   ${YELLOW}⚠️  Log file not found${NC}"
fi

# Check API endpoint
echo ""
echo "6. Checking API Endpoint..."
API_RESPONSE=$(curl -s http://localhost:8000/api/loket 2>/dev/null)
if [ ! -z "$API_RESPONSE" ]; then
    echo -e "   ${GREEN}✅ API endpoint responding${NC}"
else
    echo -e "   ${YELLOW}⚠️  API endpoint not responding${NC}"
fi

# Check Livewire
echo ""
echo "7. Checking Livewire..."
if php artisan route:list 2>/dev/null | grep -q "livewire"; then
    echo -e "   ${GREEN}✅ Livewire routes registered${NC}"
else
    echo -e "   ${YELLOW}⚠️  Livewire routes not found${NC}"
fi

echo ""
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━"
echo -e "${GREEN}✅ Health check complete!${NC}"
echo ""
echo "Quick commands:"
echo "  • Start server: php artisan serve"
echo "  • Test database: php artisan tinker --execute=\"DB::table('users')->count();\""
echo "  • View logs: tail -f storage/logs/laravel.log"
echo "  • Clear cache: php artisan optimize:clear"
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━"

