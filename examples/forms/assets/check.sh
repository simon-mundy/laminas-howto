#!/usr/bin/env bash
set -euo pipefail
cd "$(dirname "$0")"

built=$(mktemp)
trap 'rm -f "$built"' EXIT
bash build.sh "$built"

for app in ../mezzio ../mvc ../../authentication/mezzio ../../authentication/mvc; do
    diff -q "$built" "$app/public/css/app.css" || { echo "Run npm run build in examples/forms/assets"; exit 1; }
done
