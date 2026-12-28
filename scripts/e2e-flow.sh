#!/bin/sh
# Alur penuh dari database kosong: akun pertama lewat CLI, lalu Playwright (e2e/flow).
# Memakai project Docker Compose terpisah yang dihapus setelahnya, sehingga database
# pengembangan tidak tersentuh.
#
#   scripts/e2e-flow.sh            uji saja
#   scripts/e2e-flow.sh panduan    sekaligus menyimpan tangkapan layar ke e2e/guide/
#
# FLOW_COMPOSE_FILE  berkas compose tambahan, mis. untuk menyetel jam server
# E2E_TODAY          tanggal Y-m-d bila jam server disetel
set -eu

cd "$(dirname "$0")/.."

export APP_PORT="${FLOW_APP_PORT:-8090}" FORWARD_DB_PORT="${FLOW_DB_PORT:-3317}"
nip="999900000000000001"
password="$(LC_ALL=C tr -dc 'A-Za-z0-9' </dev/urandom | head -c 24)Aa1!"
guide=""
[ "${1:-}" = "panduan" ] && guide="guide"

compose() {
    docker compose -p simapel-flow -f compose.yaml ${FLOW_COMPOSE_FILE:+-f "$FLOW_COMPOSE_FILE"} "$@"
}

trap 'compose --profile e2e down -v >/dev/null 2>&1' EXIT

./scripts/check-playwright-version.sh
compose up -d --wait db app web
compose exec -T app php artisan migrate --force

# Kata sandi diminta tersembunyi, jadi masukannya dikirim lewat pseudo-terminal.
{ sleep 3; printf '%s\n' "$password"; sleep 1; printf '%s\n' "$password"; sleep 1; } |
    compose exec -T app script -qec "php artisan simapel:user:create --nip=$nip --name='Admin Contoh' --email=admin@example.test --role=super_admin --permanent-password" /dev/null |
    grep 'Akun dibuat'

compose --profile e2e run --rm -T -e E2E_NIP="$nip" -e E2E_PASSWORD="$password" -e E2E_GUIDE_DIR="$guide" -e E2E_TODAY="${E2E_TODAY:-}" playwright \
    sh -c "npm ci --no-audit --no-fund --loglevel=error && npx playwright test --config playwright.flow.config.ts"
