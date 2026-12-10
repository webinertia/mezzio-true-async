FROM trueasync/php-true-async:1.1.0-php8.6

STOPSIGNAL SIGTERM

COPY --from=composer:2.11.3 /usr/bin/composer /usr/bin/composer

RUN set -eux; \
    apt-get update; \
    apt-get install -y --no-install-recommends git unzip; \
    rm -rf /var/lib/apt/lists/*

COPY docker/async/php-dev.ini /etc/php.d/zz-webware-dev.ini
COPY docker/async/dev-entrypoint.sh /usr/local/bin/dev-entrypoint.sh

RUN chmod +x /usr/local/bin/dev-entrypoint.sh

WORKDIR /app
