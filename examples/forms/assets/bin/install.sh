#!/usr/bin/env bash
set -euo pipefail

npm install --save-dev sass@^1.108.2
npx sass --no-source-map scss/app.scss public/css/app.css
