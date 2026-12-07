#!/usr/bin/env bash
set -euo pipefail

composer require --with-all-dependencies \
    mezzio/mezzio-authentication:^1.14 \
    mezzio/mezzio-authentication-session:^1.13 \
    "$@"
