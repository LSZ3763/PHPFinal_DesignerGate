FROM php:8.2-apache

# 1. 安裝基礎套件與 PHP 擴充
RUN apt-get update && apt-get install -y \
    libpng-dev libjpeg-dev libfreetype6-dev zip unzip git \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) gd pdo_mysql mysqli

RUN a2enmod rewrite

# 2. 複製專案原始碼
COPY . /var/www/html/
RUN chown -R www-data:www-data /var/www/html

# 3. 🔥 重要：修改 Apache 設定，讓它監聽 Render 動態提供的 $PORT
# Render 預設會給一個 $PORT 環境變數（通常是 10000）
RUN sed -i 's/Listen 80/Listen ${PORT}/g' /etc/apache2/ports.conf
RUN sed -i 's/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/g' /etc/apache2/sites-available/000-default.conf

# 告知 Render 這個容器會使用這個 Port
EXPOSE 80