#!/usr/bin/env bash

# Installs the latest Symfony CLI in /usr/local/bin.
# Needs GH_TOKEN: when GitHub is overloaded, anonymous release downloads are the first to fail.

set -euo pipefail

archive="$(mktemp -d)/symfony-cli.tar.gz"

for delay in 0 5 10 20 40 60; do
    sleep "$delay"

    if timeout 60 gh release download --repo symfony-cli/symfony-cli --pattern symfony-cli_linux_amd64.tar.gz --output "$archive" --clobber; then
        sudo tar -xzf "$archive" -C /usr/local/bin symfony
        symfony version --no-ansi
        exit 0
    fi
done

echo '::error::Could not download the Symfony CLI.'
exit 1
