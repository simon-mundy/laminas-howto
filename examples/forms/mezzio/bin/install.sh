#!/usr/bin/env bash
set -euo pipefail

composer require --with-all-dependencies \
    laminas/laminas-form:^3.25 \
    laminas/laminas-hydrator:^4.16 \
    laminas/laminas-i18n:^2.33 \
    laminas/laminas-uri:^2.13 \
    laminas/laminas-view:^2.44 \
    mezzio/mezzio-csrf:^1.12 \
    mezzio/mezzio-flash:^1.11 \
    mezzio/mezzio-laminasviewrenderer:^2.19 \
    mezzio/mezzio-session-ext:^1.22 \
    "$@"
