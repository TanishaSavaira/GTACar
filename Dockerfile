FROM php:8.3-apache

# Ekstensi PostgreSQL untuk Supabase (curl, mbstring, fileinfo sudah ada di image ini)
RUN apt-get update && apt-get install -y --no-install-recommends libpq-dev \
    && docker-php-ext-install pdo_pgsql pgsql \
    && rm -rf /var/lib/apt/lists/*

# Pengaturan PHP versi produksi (error tidak ditampilkan ke pengunjung)
RUN mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"

# Izinkan .htaccess (melarang akses file .sql dan eksekusi PHP di folder uploads)
RUN printf '<Directory /var/www/html>\n    AllowOverride All\n</Directory>\n' > /etc/apache2/conf-available/override.conf \
    && a2enconf override

COPY . /var/www/html/
RUN chown -R www-data:www-data /var/www/html/uploads

EXPOSE 80
