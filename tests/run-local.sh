#!/bin/sh
# コンテンシャルのローカル環境専用・データを保存しない統合試験。
set -eu
WP_PATH=${1:-/var/www/contencial.co.jp}
SCRIPT_DIR=$(CDPATH= cd -- "$(dirname -- "$0")" && pwd -P)
exec 9>"${TMPDIR:-/tmp}/ksas-schema-integration.lock"
if ! flock -n 9; then
    printf '%s\n' '別の統合試験が実行中です。' >&2
    exit 1
fi
if [ "$(cd "$WP_PATH" 2>/dev/null && pwd -P)" != '/var/www/contencial.co.jp' ]; then
    printf '%s\n' '対象外のWordPressです。試験を中止します。' >&2
    exit 1
fi
if [ "$(wp --path="$WP_PATH" config get DB_HOST --type=constant)" != 'localhost' ]; then
    printf '%s\n' 'ローカルDB以外への接続は禁止です。' >&2
    exit 1
fi
if [ "$(wp --path="$WP_PATH" --skip-plugins --skip-themes option get home)" != 'http://localhost-contencial' ]; then
    printf '%s\n' '想定外のサイトです。試験を中止します。' >&2
    exit 1
fi
wp --path="$WP_PATH" eval-file "$SCRIPT_DIR/schema-integration.php"
