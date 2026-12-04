#!/usr/bin/env bash
set -euo pipefail
assets=$(cd "$(dirname "$0")/.." && pwd)

project=$(mktemp -d)
trap 'rm -rf "$project"' EXIT
cp -R "$assets/scss" "$project/scss"
cd "$project"
echo '{}' > package.json
bash "$assets/bin/install.sh"
test -s public/css/app.css
