#!/usr/bin/env bash
set -euo pipefail
mkdir -p dist/vk-ai-connector
for file in vk-ai-connector.php readme.txt; do cp "$file" dist/vk-ai-connector/; done
for dir in assets inc languages vendor; do cp -R "$dir" dist/vk-ai-connector/; done
if [[ -f LICENSE ]]; then cp LICENSE dist/vk-ai-connector/; fi
(cd dist && zip -qr vk-ai-connector.zip vk-ai-connector)
