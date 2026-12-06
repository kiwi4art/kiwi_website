#!/bin/sh
# Execute before the release switch. Nonzero means activation must stop.
set -eu
test -f artisan
test -f release-frontend/index.html
exec "${PHP_BIN:-php}" artisan kiwi:check-release
