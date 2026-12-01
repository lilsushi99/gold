#!/bin/sh
# Simulates BOTH cPanel layouts from dist/orisa-cms-release.zip against a fresh database and runs tests/manual/deploy_check.py.
# Needs: mysql root access (local), php, python3 with Pillow + lxml, the dev admin password as $1.
set -e
PW="$1"; ZIP=dist/orisa-cms-release.zip; ROOT=$(pwd)
mysql -e "DROP DATABASE IF EXISTS orisa_deploy; CREATE DATABASE orisa_deploy CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci; GRANT ALL ON orisa_deploy.* TO 'orisa'@'127.0.0.1'; GRANT ALL ON orisa_deploy.* TO 'orisa'@'localhost'; FLUSH PRIVILEGES;"
unzip -p $ZIP orisa/database/sql/complete_database.sql | mysql orisa_deploy
KEY="base64:$(php -r 'echo base64_encode(random_bytes(32));')"
mkenv(){ printf 'APP_NAME="Orisa CMS"\nAPP_ENV=production\nAPP_KEY=%s\nAPP_DEBUG=false\nAPP_URL=http://127.0.0.1:%s\nDB_CONNECTION=mysql\nDB_HOST=127.0.0.1\nDB_PORT=3306\nDB_DATABASE=orisa_deploy\nDB_USERNAME=orisa\nDB_PASSWORD=orisa_dev_pw\nSESSION_DRIVER=database\nCACHE_STORE=database\nQUEUE_CONNECTION=sync\nFILESYSTEM_DISK=public\n' "$KEY" "$2" > $1/.env; }
rm -rf /tmp/cpA /tmp/cpB; mkdir -p /tmp/cpA /tmp/cpB
unzip -q $ZIP -d /tmp/cpA; mkenv /tmp/cpA/orisa 8101
unzip -q $ZIP -d /tmp/cpB; mkdir -p /tmp/cpB/public_html; cp -r /tmp/cpB/orisa/public/. /tmp/cpB/public_html/; cp /tmp/cpB/orisa/deploy/index.public_html.php /tmp/cpB/public_html/index.php; rm -rf /tmp/cpB/orisa/public; mkenv /tmp/cpB/orisa 8102
for d in /tmp/cpA/orisa /tmp/cpB/orisa; do (cd $d && php artisan config:cache >/dev/null && php artisan view:cache >/dev/null); done
(cd /tmp/cpA/orisa && php artisan route:cache >/dev/null)
(cd /tmp/cpA/orisa && setsid nohup php -S 127.0.0.1:8101 -t public >/tmp/cpA.log 2>&1 </dev/null &)
(cd /tmp/cpB && setsid nohup php -S 127.0.0.1:8102 -t public_html >/tmp/cpB.log 2>&1 </dev/null &)
sleep 3
for L in "A 8101" "B 8102"; do set -- $L; echo "=== layout $1 (port $2)"; python3 tests/manual/deploy_check.py http://127.0.0.1:$2 admin@orisa.test "$PW" | grep -E "FAIL|checks passed"; done
