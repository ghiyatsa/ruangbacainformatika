#!/usr/bin/env bash
# Deploy ruangbacainformatika ke server produksi.
#
# Pemakaian:
#   scripts/deploy.sh                # deploy origin/main terbaru
#   scripts/deploy.sh v1.32.1        # deploy tag/commit tertentu
#   scripts/deploy.sh --rollback     # kembali ke revisi deploy sebelumnya
#
# Variabel lingkungan opsional:
#   PHP_FPM_SERVICE=php8.4-fpm       unit systemd PHP-FPM (default: php8.4-fpm)
#   DEPLOY_BRANCH=main               branch default bila tanpa argumen
#   DEPLOY_REMOTE=origin
#   DEPLOY_MAINTENANCE=0             lewati maintenance mode
#   DEPLOY_ALLOW_NON_FAST_FORWARD=1  izinkan deploy ke revisi yang bukan turunan HEAD
#
# Catatan keselamatan:
# - Tidak ada `git reset --hard`: perubahan lokal pada file terlacak
#   menggagalkan deploy, dan `git checkout` menolak menimpa file yang bentrok.
# - Revisi sebelumnya dicatat di storage/deploy/previous_revision.
# - `--rollback` hanya mengembalikan kode; migrasi database TIDAK di-rollback.
#   Pulihkan dump database bila migrasi terakhir bersifat merusak.
# - Reload PHP-FPM wajib karena OPcache memakai validate_timestamps=Off.
set -euo pipefail

APP_DIR="/www/wwwroot/ruangbacainformatika.ghiyatsa.web.id"
SSR_PORT=13714
SSR_LOG="/tmp/ssr.log"
PHP_FPM_SERVICE="${PHP_FPM_SERVICE:-php8.4-fpm}"
DEPLOY_BRANCH="${DEPLOY_BRANCH:-main}"
DEPLOY_REMOTE="${DEPLOY_REMOTE:-origin}"
DEPLOY_MAINTENANCE="${DEPLOY_MAINTENANCE:-1}"
DEPLOY_ALLOW_NON_FAST_FORWARD="${DEPLOY_ALLOW_NON_FAST_FORWARD:-0}"
STATE_DIR="$APP_DIR/storage/deploy"
PREVIOUS_FILE="$STATE_DIR/previous_revision"

cd "$APP_DIR"

TARGET=""
ROLLBACK=0
for arg in "$@"; do
    case "$arg" in
        --rollback) ROLLBACK=1 ;;
        -h|--help) sed -n '2,27p' "$0"; exit 0 ;;
        -*) echo "ERROR: opsi tidak dikenal: $arg" >&2; exit 2 ;;
        *)
            if [ -n "$TARGET" ]; then
                echo "ERROR: hanya satu target (tag/commit) yang boleh diberikan" >&2
                exit 2
            fi
            TARGET="$arg"
            ;;
    esac
done

if [ "$ROLLBACK" = 1 ] && [ -n "$TARGET" ]; then
    echo "ERROR: --rollback tidak bisa digabung dengan target eksplisit" >&2
    exit 2
fi

# --- 1. Tentukan revisi tujuan ----------------------------------------------
# Warisan deploy lama yang dijalankan sebagai root: .git bisa berisi file
# milik root. Rapikan izin tulis sebelum operasi git sebagai ubuntu.
chmod -R 777 .git/objects .git/refs .git/logs 2>/dev/null || true

sudo -u ubuntu -H git -C "$APP_DIR" fetch --tags --prune "$DEPLOY_REMOTE"

if [ "$ROLLBACK" = 1 ]; then
    if [ ! -f "$PREVIOUS_FILE" ]; then
        echo "ERROR: belum ada revisi sebelumnya yang tercatat di $PREVIOUS_FILE" >&2
        exit 1
    fi
    TARGET="$(cat "$PREVIOUS_FILE")"
fi

if [ -n "$TARGET" ]; then
    TARGET_REV="$(sudo -u ubuntu -H git -C "$APP_DIR" rev-parse --verify "$TARGET^{commit}")"
else
    TARGET_REV="$(sudo -u ubuntu -H git -C "$APP_DIR" rev-parse --verify "$DEPLOY_REMOTE/$DEPLOY_BRANCH^{commit}")"
fi

CURRENT_REV="$(sudo -u ubuntu -H git -C "$APP_DIR" rev-parse HEAD)"

# --- 2. Lindungi perubahan lokal --------------------------------------------
# Jangan pernah reset --hard: kerja darurat di server harus diselamatkan dulu.
if [ -n "$(sudo -u ubuntu -H git -C "$APP_DIR" status --porcelain --untracked-files=no)" ]; then
    echo "ERROR: ada perubahan lokal pada file terlacak di server; deploy dibatalkan." >&2
    sudo -u ubuntu -H git -C "$APP_DIR" status --short --untracked-files=no >&2
    echo "Commit/stash perubahan itu (atau salin ke luar) lalu jalankan ulang deploy." >&2
    exit 1
fi

# Commit lokal yang tidak ada di target akan "hilang" dari HEAD setelah
# checkout. Tolak kecuali memang sengaja (mis. deploy hotfix di luar main).
if [ "$ROLLBACK" = 0 ] && [ "$CURRENT_REV" != "$TARGET_REV" ] \
    && [ "$DEPLOY_ALLOW_NON_FAST_FORWARD" != 1 ]; then
    if ! sudo -u ubuntu -H git -C "$APP_DIR" merge-base --is-ancestor "$CURRENT_REV" "$TARGET_REV"; then
        echo "ERROR: HEAD server bukan leluhur dari target deploy." >&2
        echo "Kemungkinan ada commit lokal yang belum di-push. Push dulu, atau pindahkan" >&2
        echo "commit itu ke branch lain, atau jalankan dengan DEPLOY_ALLOW_NON_FAST_FORWARD=1." >&2
        exit 1
    fi
fi

# --- 3. Catat revisi sebelumnya untuk rollback -------------------------------
if [ "$ROLLBACK" = 0 ] && [ "$CURRENT_REV" != "$TARGET_REV" ]; then
    sudo -u www mkdir -p "$STATE_DIR"
    printf '%s\n' "$CURRENT_REV" | sudo -u www tee "$PREVIOUS_FILE" >/dev/null
fi

# --- 4. Maintenance mode ----------------------------------------------------
# Aplikasi dinyalakan lagi oleh trap, termasuk bila deploy gagal di tengah.
if [ "$DEPLOY_MAINTENANCE" = 1 ]; then
    sudo -u www php artisan down --retry=60 || true
fi

cleanup() {
    if [ "$DEPLOY_MAINTENANCE" = 1 ]; then
        sudo -u www php artisan up || true
    fi
}
trap cleanup EXIT

# --- 5. Pindahkan kode ke revisi tujuan --------------------------------------
# checkout (bukan reset --hard) menjaga symlink public/assets, .env, dan file
# untracked lain tetap utuh. Detached HEAD karena deploy berbasis tag/commit.
sudo -u ubuntu -H git -C "$APP_DIR" checkout --quiet --detach "$TARGET_REV"
echo "Revisi terpasang: $(sudo -u ubuntu -H git -C "$APP_DIR" log --oneline -1)"

# --- 6. Build client + SSR ---------------------------------------------------
# SSR bundle harus ikut di-build ulang; proses SSR lama masih memegang bundle lama.
sudo -u www npm run build:ssr

# --- 7. Migrasi & cache -------------------------------------------------------
# Bersihkan cache lama dulu agar migrate memakai .env dan kode yang baru.
sudo -u www php artisan optimize:clear

if [ "$ROLLBACK" = 0 ]; then
    sudo -u www php artisan migrate --force
else
    echo "PERINGATAN: rollback kode tanpa rollback migrasi. Restore dump DB bila perlu." >&2
fi

# File robots.txt dihapus dulu agar dibuat ulang sebagai www (bukan sisa root).
sudo rm -f public/robots.txt
sudo -u www php artisan app:generate-robots

# Cache ulang config/route/view dari kode yang baru. Bila daftar route berubah,
# route:cache di sini membangun ulang bootstrap/cache/routes-v7.php.
sudo -u www php artisan optimize

# Worker antrean memakai kode lama sampai di-restart.
sudo -u www php artisan queue:restart

# --- 8. Reload PHP-FPM --------------------------------------------------------
# OPcache validate_timestamps=Off: tanpa reload, proses lama terus menyajikan kode lama.
sudo systemctl reload "$PHP_FPM_SERVICE"

# --- 9. Restart SSR -----------------------------------------------------------
# Kill EVERY matching process and verify the port is actually free before
# starting, otherwise the new process dies with EADDRINUSE and the stale
# old one keeps serving.
for pid in $(pgrep -f 'node bootstrap/ssr/ssr.js' || true); do
    sudo kill -9 "$pid" 2>/dev/null || true
done

for _ in $(seq 1 10); do
    if ss -tln 2>/dev/null | grep -q ":$SSR_PORT "; then
        sleep 1
    else
        break
    fi
done

if ss -tln 2>/dev/null | grep -q ":$SSR_PORT "; then
    echo "ERROR: port $SSR_PORT masih dipakai, SSR tidak bisa dimulai" >&2
    sudo fuser -v "$SSR_PORT/tcp" >&2 2>&1 || true
    exit 1
fi

sudo rm -f "$SSR_LOG"
sudo -u www bash -c "cd $APP_DIR && setsid nohup node bootstrap/ssr/ssr.js > $SSR_LOG 2>&1 < /dev/null &"
sleep 5

if ss -tln 2>/dev/null | grep -q ":$SSR_PORT "; then
    echo "SSR listening on $SSR_PORT"
else
    echo "ERROR: SSR gagal start; log:" >&2
    cat "$SSR_LOG" >&2
    exit 1
fi

echo "Deploy selesai. Rollback kode: scripts/deploy.sh --rollback"
