#!/usr/bin/env bash
set -euo pipefail

composer require --with-all-dependencies \
    laminas/laminas-authentication:^2.21 \
    laminas/laminas-mvc-plugin-identity:^1.7 \
    "$@"
