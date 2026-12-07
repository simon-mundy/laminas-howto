#!/usr/bin/env bash
set -euo pipefail
cd "$(dirname "$0")"

# Sass accepts a source only once per process, so each application has its own watcher
trap 'kill $(jobs -p) 2>/dev/null || true' EXIT
npx sass --watch --no-source-map scss/app.scss:../mezzio/public/css/app.css &
npx sass --watch --no-source-map scss/app.scss:../mvc/public/css/app.css &
npx sass --watch --no-source-map scss/app.scss:../../authentication/mezzio/public/css/app.css &
npx sass --watch --no-source-map scss/app.scss:../../authentication/mvc/public/css/app.css &
wait
