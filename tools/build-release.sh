#!/bin/sh
# Builds dist/orisa-cms-release.zip - everything needed on the server (app + production vendor + public assets + SQL).
# Run from the repository root with a production `vendor/` (composer install --no-dev) already present.
set -e
OUT=dist; STAGE=$OUT/orisa; rm -rf "$OUT"; mkdir -p "$STAGE"
php artisan optimize:clear >/dev/null 2>&1 || true
rsync -a --delete \
  --exclude '.git' --exclude '.env' --exclude '/1.*' --exclude '/2.*' --exclude '/3.*' --exclude '/4.*' --exclude '/dist' \
  --exclude '/tests' --exclude '/tools' --exclude '.phpunit*' --exclude 'storage/logs/*' --exclude 'storage/framework/cache/data/*' \
  --exclude 'storage/framework/sessions/*' --exclude 'storage/framework/views/*' --exclude 'public/uploads/media' --exclude 'public/storage' \
  --exclude 'node_modules' --exclude '*.rar' --exclude 'Download More*' --exclude 'phpunit.xml' ./ "$STAGE/"
mkdir -p "$STAGE/storage/logs" "$STAGE/storage/framework/"{cache/data,sessions,views} "$STAGE/bootstrap/cache"
# zip drops empty folders, so every runtime folder gets a placeholder file
for d in storage/logs storage/app storage/framework/cache/data storage/framework/sessions storage/framework/views bootstrap/cache public/uploads; do touch "$STAGE/$d/.gitkeep"; done
python3 - "$OUT" <<'PY'
import os, sys, zipfile
out = sys.argv[1]; root = os.path.join(out, 'orisa'); zf = zipfile.ZipFile(os.path.join(out, 'orisa-cms-release.zip'), 'w', zipfile.ZIP_DEFLATED, compresslevel=6)
n = 0
for d, _, files in os.walk(root):
    for f in files:
        p = os.path.join(d, f); zf.write(p, os.path.relpath(p, out)); n += 1
zf.close(); print(f'{n} files -> {out}/orisa-cms-release.zip ({os.path.getsize(os.path.join(out, "orisa-cms-release.zip"))/1048576:.1f} MB)')
PY
