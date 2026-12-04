#!/usr/bin/env bash
set -euo pipefail

composer require --with-all-dependencies \
    laminas/laminas-form:^3.25 \
    laminas/laminas-hydrator:^4.16 \
    laminas/laminas-i18n:^2.33 \
    laminas/laminas-mvc-plugin-flashmessenger:^1.11 \
    laminas/laminas-session:^2.27 \
    laminas/laminas-uri:^2.13 \
    laminas/laminas-view:^2.44 \
    "$@"
