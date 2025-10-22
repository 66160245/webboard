# ใช้ PHP 8.2 พร้อม Composer
FROM laravelsail/php82-composer:latest

# ตั้ง working directory (ตำแหน่งโค้ด Laravel)
WORKDIR /var/www/html

# ติดตั้ง system dependencies
RUN apt-get update && apt-get install -y \
    git \
    zip \
    unzip \
    nodejs \
    npm \
    && rm -rf /var/lib/apt/lists/*

# ติดตั้ง Composer dependencies
COPY composer.json composer.lock ./
RUN composer install --no-scripts --no-autoloader

# คัดลอกโค้ดทั้งหมดจากเครื่องเข้า container
COPY . .

# ติดตั้ง dependencies ของ Laravel
RUN composer install && npm install && npm run build

# ตั้ง permission ให้ storage และ bootstrap
RUN chmod -R 777 storage bootstrap/cache

# เปิด port ที่ Laravel ใช้
EXPOSE 8000

# รัน Laravel server ตอน container start
CMD ["php", "artisan", "serve", "--host=0.0.0.0", "--port=8000"]
