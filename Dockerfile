FROM php:8.3-cli

ENV COMPOSER_MEMORY_LIMIT=-1 \
    PHP_MEMORY_LIMIT=512M

RUN apt-get update \
    && apt-get install -y --no-install-recommends \
        git \
        unzip \
        libzip-dev \
        libicu-dev \
        default-mysql-client \
    && docker-php-ext-install -j"$(nproc)" zip intl pdo_mysql opcache \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

# Opcache отключён для dev (иначе правки кода не подхватываются).
RUN echo "opcache.enable_cli=0" > /usr/local/etc/php/conf.d/zz-dev.ini

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

ARG UID=1000
ARG GID=1000

RUN groupadd -f -g ${GID} appuser && \
    useradd -u ${UID} -g ${GID} -m -s /bin/bash appuser && \
    mkdir -p /app && \
    chown -R ${UID}:${GID} /app

USER appuser

WORKDIR /app

EXPOSE 8000

CMD ["php", "-S", "0.0.0.0:8000", "-t", "public"]
