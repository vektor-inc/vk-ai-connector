#!/usr/bin/env bash
set -euo pipefail
zip_path="$(realpath "${1:-dist/vk-ai-connector.zip}")"
port="${2:-${SMOKE_PORT:-9604}}"
tests_port="${3:-${SMOKE_TESTS_PORT:-9605}}"
root="$(cd "$(dirname "$0")/.." && pwd)"
tmp="$(mktemp -d)"
cleanup() {
  (cd "$tmp" && npx --prefix "$root" wp-env stop) >/dev/null 2>&1 || true
  rm -rf "$tmp"
}
trap cleanup EXIT
unzip -q "$zip_path" -d "$tmp"
plugin="$tmp/vk-ai-connector"
test -f "$plugin/vendor/autoload_packages.php"
test -d "$plugin/vendor/vektor-inc/vk-ai-connector-core"
# 更新画面に出すプラグインのアイコン（Plugin Update Checker が assets から拾う）.
test -f "$plugin/assets/icon.svg"
test -f "$plugin/assets/icon-256x256.png"
test -f "$plugin/assets/icon-128x128.png"
test ! -e "$plugin/tests"
for dependency in phpunit squizlabs wp-coding-standards yoast; do
  test ! -e "$plugin/vendor/$dependency" || { echo "開発依存が混入: $dependency" >&2; exit 1; }
done
cp "$root/bin/check-admin.php" "$plugin/.smoke-check.php"
cp "$root/bin/check-debug-log.php" "$plugin/.smoke-debug-log.php"
cat > "$tmp/.wp-env.json" <<JSON
{"core":null,"plugins":["$plugin"],"config":{"WP_DEBUG":true,"WP_DEBUG_LOG":true,"WP_DEBUG_DISPLAY":true}}
JSON
cat > "$tmp/.wp-env.override.json" <<JSON
{"port":$port,"testsPort":$tests_port}
JSON
(cd "$tmp" && npx --prefix "$root" wp-env start && (npx --prefix "$root" wp-env run cli wp plugin is-active vk-ai-connector || npx --prefix "$root" wp-env run cli wp plugin activate vk-ai-connector) && npx --prefix "$root" wp-env run cli wp eval-file wp-content/plugins/vk-ai-connector/.smoke-check.php --context=admin && npx --prefix "$root" wp-env run cli wp eval-file wp-content/plugins/vk-ai-connector/.smoke-debug-log.php)
