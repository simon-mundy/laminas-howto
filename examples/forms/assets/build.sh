#!/usr/bin/env bash
set -euo pipefail
cd "$(dirname "$0")"

for target in "$@"; do
    npx sass --no-source-map --fatal-deprecation=1.108.2 scss/app.scss "$target"
done
