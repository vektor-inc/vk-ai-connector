#!/usr/bin/env bash
set -euo pipefail
version="$1"
[[ "$version" =~ ^[0-9]+\.[0-9]+\.[0-9]+$ ]] || { echo "タグ形式が不正です: $version" >&2; exit 1; }
header="$(sed -n 's/^ \* Version:[[:space:]]*//p' vk-ai-connector.php | head -1)"
stable="$(sed -n 's/^Stable tag:[[:space:]]*//p' readme.txt | head -1)"
[[ "$version" == "$header" && "$version" == "$stable" ]] || {
  echo "タグ、プラグインヘッダー、Stable tag が一致しません" >&2
  exit 1
}
