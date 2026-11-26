# 1. Imagen base especificada en el apartado 2.2
FROM ubuntu:24.04

ENV DEBIAN_FRONTEND=noninteractive
ENV TZ=Europe/Madrid

# 2. Instalamos add-apt-repository y añadimos el PPA de Ondřej Surý
RUN apt-get update && \
    apt-get install -y software-properties-common gnupg2 ca-certificates && \
    add-apt-repository -y ppa:ondrej/php && \
    apt-get update

# 3. Instalamos Apache y PHP 8.5.12 con sus módulos fijados para resolver la vulnerabilidad
# 3. Instalamos Apache y PHP 8.5 con sus módulos
RUN apt-get install -y --no-install-recommends \
    apache2 \
    php8.5 \
    libapache2-mod-php8.5 \
    php8.5-cli \
    php8.5-common \
    php8.5-mysql \
    php8.5-pgsql \
    php8.5-sqlite3 \
    php8.5-gd \
    php8.5-zip \
    php8.5-bcmath \
    php8.5-mbstring \
    php8.5-xml \
    php8.5-curl \
    php8.5-intl \
    unzip \
    zip \
    git \
    curl && \
    rm -rf /var/lib/apt/lists/*

# 4. Copiamos Composer oficial
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# 5. Configuración de módulos y directorios de Apache
RUN a2enmod rewrite && \
    a2dismod -f autoindex && \
    mkdir -p /var/run/apache2 /var/lock/apache2 /var/log/apache2 && \
    chown -R www-data:www-data /var/run/apache2 /var/lock/apache2 /var/log/apache2

# Si tienes configuración personalizada de Apache:
COPY ./config/apache2.conf /etc/apache2/apache2.conf

# 6. Establecer DocumentRoot apuntando a /public de Laravel
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf && \
    sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

# 7. Directorio de trabajo y copia de la aplicación Laravel
WORKDIR /var/www/html/
COPY ./app /var/www/html/

# 8. Instalación de dependencias de Composer
ENV COMPOSER_ALLOW_SUPERUSER=1
RUN composer install \
    --no-interaction \
    --prefer-dist \
    --optimize-autoloader

# 9. Asignación de permisos para Laravel
RUN chown -R www-data:www-data \
        /var/www/html/storage \
        /var/www/html/bootstrap/cache \
        /var/www/html/database && \
    chmod -R 775 \
        /var/www/html/storage \
        /var/www/html/bootstrap/cache \
        /var/www/html/database

EXPOSE 80
CMD ["apachectl", "-D", "FOREGROUND"]

# Habilitamos el módulo SSL de Apache
RUN a2enmod ssl

# Copiamos la configuración del VirtualHost HTTPS
COPY ./config/truehand-ssl.conf /etc/apache2/sites-available/truehand-ssl.conf

# Desactivamos el sitio por defecto y activamos el nuestro
RUN a2dissite 000-default && a2ensite truehand-ssl

# Exponemos el puerto HTTPS
EXPOSE 443
