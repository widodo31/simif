# 1. Menggunakan PHP 8.4 dengan Apache
FROM php:8.4-apache

# 2. Mengatur dokumen root ke folder public
Env APACHE_DOCUMENT_ROOT=/var/www/html/public

# 3. Mengubah konfigurasi Apache
RUN sed -ri 's!/var/www/html!/var/www/html/public!g' \
    /etc/apache2/sites-available/000-default.conf \
    /etc/apache2/apache2.conf

# 4. Menginstal ekstensi MySQLi
RUN docker-php-ext-install mysqli

# 5. Mengaktifkan Apache Rewrite
RUN a2enmod rewrite

# 6. Mengizinkan konfigurasi .htaccess pada folder public
RUN printf '<Directory /var/www/html/public>\n\
    AllowOverride All\n\
    Require all granted\n\
</Directory>\n' >> /etc/apache2/apache2.conf

# 7. Menentukan direktori kerja aplikasi
WORKDIR /var/www/html