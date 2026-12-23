#!/usr/bin/env bash
set -euo pipefail

if [[ $# -ne 1 || -e "$1" ]]; then
    echo 'Gunakan: bash deploy/infinityfree/build.sh <folder-baru>' >&2
    exit 1
fi

templates="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
project="$(cd "$templates/../.." && pwd)"
mkdir -p "$1"
htdocs="$(cd "$1" && pwd)/htdocs"
app="$htdocs/_app"

mkdir -p "$app/database" "$app/bootstrap/cache" "$app/storage/app/private" "$app/storage/app/public" \
    "$app/storage/framework/cache/data" "$app/storage/framework/sessions" \
    "$app/storage/framework/views" "$app/storage/logs"

cp -R "$project"/{app,config,lang,resources,routes} "$app/"
cp -R "$project/database/"{factories,migrations,seeders} "$app/database/"
cp "$project"/{artisan,composer.json,composer.lock} "$app/"
cp "$project/bootstrap/"{app.php,providers.php} "$app/bootstrap/"
cp -R "$project/public/assets" "$htdocs/"
cp "$project/public/robots.txt" "$htdocs/robots.txt"

cp "$templates/index.php" "$htdocs/index.php"
cp "$templates/htdocs.htaccess" "$htdocs/.htaccess"
cp "$templates/private.htaccess" "$app/.htaccess"
cp "$templates/env.example" "$app/.env.example"

composer --working-dir="$app" install \
    --no-dev --optimize-autoloader --prefer-dist --no-interaction --no-progress
find "$app/bootstrap/cache" -maxdepth 1 -type f -name '*.php' -delete

python3 - "$htdocs" <<'PY'
from pathlib import Path
import sys

for path in Path(sys.argv[1]).rglob('*'):
    if not path.is_file():
        continue
    if path.name == '.htaccess':
        limit = 10_000
    elif path.suffix in {'.php', '.html', '.js'}:
        limit = 1_000_000
    else:
        limit = 10_000_000
    if path.stat().st_size >= limit:
        sys.exit(f'Ukuran melewati batas InfinityFree: {path}')
PY

echo "Build siap di $htdocs"
