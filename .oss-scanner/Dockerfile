# Build of the OSS Scanner (https://github.com/anthropics/oss-scanner), with the repository root as context.
# It mirrors the PHP 8.5 job of .github/workflows/unit-tests.yaml with stable dependencies: the root dependencies,
# .github/build-packages.php to make the packages load each other from the checkout, then `composer update` in each
# package, the bridges last. It also installs the JS dependencies with pnpm, as the js job does.
# `git checkout` then restores the composer.json files that build-packages.php rewrote, so that a patch made in the
# image only holds its own changes.
# The scan runs without network access: every dependency is installed here.
FROM php:8.5-cli-trixie

ENV COLUMNS=120 \
    COMPOSER_ALLOW_SUPERUSER=1 \
    COMPOSER_NO_INTERACTION=1 \
    COREPACK_ENABLE_DOWNLOAD_PROMPT=0 \
    CREATE_SNAPSHOTS=false

RUN apt-get update \
    && apt-get install -y --no-install-recommends ca-certificates git unzip \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer
COPY --from=mlocati/php-extension-installer:2 /usr/bin/install-php-extensions /usr/local/bin/
COPY --from=node:22-trixie-slim /usr/local/bin/node /usr/local/bin/
COPY --from=node:22-trixie-slim /usr/local/lib/node_modules/corepack /usr/local/lib/node_modules/corepack

RUN install-php-extensions gd imagick intl zip \
    && printf '%s\n' date.timezone=UTC memory_limit=-1 > /usr/local/etc/php/conf.d/zz-unit-tests.ini \
    && ln -s ../lib/node_modules/corepack/dist/corepack.js /usr/local/bin/corepack \
    && corepack enable pnpm

COPY . /src
WORKDIR /src

RUN composer update --no-progress \
    && php .github/build-packages.php \
    && for p in $(dirname src/*/composer.json src/*/src/Bridge/*/composer.json); do \
        composer --working-dir="$p" config minimum-stability stable \
        && composer --working-dir="$p" update --no-progress || exit 1; \
    done \
    && git checkout -- .

RUN pnpm install --frozen-lockfile

RUN for p in $(dirname src/*/composer.json src/*/src/Bridge/*/composer.json); do \
        (cd "$p" && vendor/bin/phpunit --exclude-group network --exclude-group not-root) \
            || echo "WARNING: PHPUnit reported failures in $p"; \
    done; \
    for p in $(dirname src/*/assets/vitest.config.mjs); do \
        (cd "$p" && pnpm exec vitest --run) || echo "WARNING: Vitest reported failures in $p"; \
    done
