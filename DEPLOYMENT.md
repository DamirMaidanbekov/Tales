# 🚀 Production Deployment Guide

Руководство по развертыванию Story Generator в продакшн среде.

## 📋 Содержание

1. [Требования](#требования)
2. [Подготовка сервера](#подготовка-сервера)
3. [Развертывание Python API](#развертывание-python-api)
4. [Развертывание Yii2 Module](#развертывание-yii2-module)
5. [Настройка веб-сервера](#настройка-веб-сервера)
6. [Безопасность](#безопасность)
7. [Мониторинг](#мониторинг)
8. [Резервное копирование](#резервное-копирование)

## Требования

### Минимальные требования сервера

- **OS**: Ubuntu 20.04 LTS или выше / CentOS 8+ / Windows Server 2019+
- **CPU**: 2 cores
- **RAM**: 4 GB
- **Disk**: 20 GB SSD
- **Network**: Стабильное интернет соединение

### Программное обеспечение

- Python 3.8+
- PHP 7.4+ (PHP-FPM)
- Nginx 1.18+ или Apache 2.4+
- Supervisor (для управления Python процессами)
- SSL сертификат (Let's Encrypt рекомендуется)

## Подготовка сервера

### Ubuntu/Debian

```bash
# Обновление системы
sudo apt update && sudo apt upgrade -y

# Установка необходимых пакетов
sudo apt install -y python3 python3-pip python3-venv \
    nginx php7.4-fpm php7.4-cli php7.4-curl php7.4-mbstring \
    supervisor git curl

# Установка Composer для PHP
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer
```

### CentOS/RHEL

```bash
# Обновление системы
sudo yum update -y

# Установка EPEL репозитория
sudo yum install epel-release -y

# Установка необходимых пакетов
sudo yum install -y python3 python3-pip nginx php-fpm php-cli \
    php-curl php-mbstring supervisor git curl
```

## Развертывание Python API

### 1. Создание пользователя для приложения

```bash
# Создание пользователя
sudo useradd -m -s /bin/bash storyapi
sudo su - storyapi
```

### 2. Клонирование и настройка

```bash
# Клонирование проекта
cd /home/storyapi
git clone <your-repository> tales
cd tales/python-api

# Создание виртуального окружения
python3 -m venv venv
source venv/bin/activate

# Установка зависимостей
pip install -r requirements.txt

# Установка дополнительных инструментов для продакшн
pip install gunicorn setproctitle
```

### 3. Настройка окружения

```bash
# Создание .env файла
nano .env
```

Добавьте:
```env
OPENAI_API_KEY=your_actual_api_key_here
```

```bash
# Установка прав
chmod 600 .env
```

### 4. Настройка Supervisor

Выйдите из пользователя storyapi:
```bash
exit
```

Создайте конфигурацию Supervisor:
```bash
sudo nano /etc/supervisor/conf.d/storyapi.conf
```

Добавьте:
```ini
[program:storyapi]
command=/home/storyapi/tales/python-api/venv/bin/gunicorn app.main:app -w 4 -k uvicorn.workers.UvicornWorker --bind 127.0.0.1:8000
directory=/home/storyapi/tales/python-api
user=storyapi
autostart=true
autorestart=true
stopasgroup=true
killasgroup=true
stderr_logfile=/var/log/storyapi/error.log
stdout_logfile=/var/log/storyapi/access.log
environment=PATH="/home/storyapi/tales/python-api/venv/bin"
```

Создайте директорию для логов:
```bash
sudo mkdir -p /var/log/storyapi
sudo chown storyapi:storyapi /var/log/storyapi
```

Запустите сервис:
```bash
sudo supervisorctl reread
sudo supervisorctl update
sudo supervisorctl start storyapi
sudo supervisorctl status storyapi
```

## Развертывание Yii2 Module

### 1. Установка Yii2 приложения

Если у вас еще нет Yii2 приложения:

```bash
cd /var/www
sudo composer create-project --prefer-dist yiisoft/yii2-app-basic story-frontend
sudo chown -R www-data:www-data story-frontend
```

### 2. Интеграция модуля

```bash
cd /var/www/story-frontend

# Копирование модуля
sudo cp -r /home/storyapi/tales/yii2-module/story modules/

# Установка прав
sudo chown -R www-data:www-data modules/story
```

### 3. Настройка конфигурации

Редактируйте `config/web.php`:

```bash
sudo nano config/web.php
```

Добавьте:
```php
'modules' => [
    'story' => [
        'class' => 'app\modules\story\Module',
        'pythonApiUrl' => 'http://127.0.0.1:8000',
        'timeout' => 60,
    ],
],
```

## Настройка веб-сервера

### Nginx конфигурация

Создайте конфигурацию для Python API:

```bash
sudo nano /etc/nginx/sites-available/storyapi
```

```nginx
upstream storyapi {
    server 127.0.0.1:8000;
}

server {
    listen 80;
    server_name api.yourdomain.com;

    # Redirect to HTTPS
    return 301 https://$server_name$request_uri;
}

server {
    listen 443 ssl http2;
    server_name api.yourdomain.com;

    # SSL configuration
    ssl_certificate /etc/letsencrypt/live/api.yourdomain.com/fullchain.pem;
    ssl_certificate_key /etc/letsencrypt/live/api.yourdomain.com/privkey.pem;
    ssl_protocols TLSv1.2 TLSv1.3;
    ssl_ciphers HIGH:!aNULL:!MD5;

    # Security headers
    add_header X-Frame-Options "SAMEORIGIN" always;
    add_header X-Content-Type-Options "nosniff" always;
    add_header X-XSS-Protection "1; mode=block" always;

    location / {
        proxy_pass http://storyapi;
        proxy_set_header Host $host;
        proxy_set_header X-Real-IP $remote_addr;
        proxy_set_header X-Forwarded-For $proxy_add_x_forwarded_for;
        proxy_set_header X-Forwarded-Proto $scheme;
        
        # Disable buffering for streaming
        proxy_buffering off;
        proxy_request_buffering off;
        
        # Timeouts
        proxy_connect_timeout 60s;
        proxy_send_timeout 60s;
        proxy_read_timeout 60s;
    }

    # Health check endpoint
    location /health {
        proxy_pass http://storyapi/health;
        access_log off;
    }
}
```

Создайте конфигурацию для Yii2 приложения:

```bash
sudo nano /etc/nginx/sites-available/story-frontend
```

```nginx
server {
    listen 80;
    server_name yourdomain.com www.yourdomain.com;
    return 301 https://$server_name$request_uri;
}

server {
    listen 443 ssl http2;
    server_name yourdomain.com www.yourdomain.com;
    root /var/www/story-frontend/web;
    index index.php;

    # SSL configuration
    ssl_certificate /etc/letsencrypt/live/yourdomain.com/fullchain.pem;
    ssl_certificate_key /etc/letsencrypt/live/yourdomain.com/privkey.pem;
    ssl_protocols TLSv1.2 TLSv1.3;
    ssl_ciphers HIGH:!aNULL:!MD5;

    charset utf-8;
    client_max_body_size 128M;

    # Disable buffering for streaming responses
    fastcgi_buffering off;
    proxy_buffering off;

    location / {
        try_files $uri $uri/ /index.php?$args;
    }

    location ~ \.php$ {
        include fastcgi_params;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        fastcgi_pass unix:/var/run/php/php7.4-fpm.sock;
        try_files $uri =404;
        
        # Disable buffering for streaming
        fastcgi_buffering off;
        fastcgi_request_buffering off;
        
        # Increase timeouts for long requests
        fastcgi_read_timeout 60s;
        fastcgi_send_timeout 60s;
    }

    location ~ /\.(ht|svn|git) {
        deny all;
    }
}
```

Активируйте конфигурации:

```bash
sudo ln -s /etc/nginx/sites-available/storyapi /etc/nginx/sites-enabled/
sudo ln -s /etc/nginx/sites-available/story-frontend /etc/nginx/sites-enabled/

# Проверка конфигурации
sudo nginx -t

# Перезапуск Nginx
sudo systemctl restart nginx
```

### Установка SSL сертификата

```bash
# Установка Certbot
sudo apt install certbot python3-certbot-nginx -y

# Получение сертификата для API
sudo certbot --nginx -d api.yourdomain.com

# Получение сертификата для фронтенда
sudo certbot --nginx -d yourdomain.com -d www.yourdomain.com

# Автоматическое обновление
sudo certbot renew --dry-run
```

## Безопасность

### 1. Firewall настройка

```bash
# UFW (Ubuntu)
sudo ufw allow 22/tcp
sudo ufw allow 80/tcp
sudo ufw allow 443/tcp
sudo ufw enable

# FirewallD (CentOS)
sudo firewall-cmd --permanent --add-service=http
sudo firewall-cmd --permanent --add-service=https
sudo firewall-cmd --permanent --add-service=ssh
sudo firewall-cmd --reload
```

### 2. Ограничение rate limiting

Добавьте в Nginx конфигурацию:

```nginx
# В http блок /etc/nginx/nginx.conf
http {
    # Rate limiting
    limit_req_zone $binary_remote_addr zone=storylimit:10m rate=10r/m;
    
    # В server блок
    location /generate_story {
        limit_req zone=storylimit burst=5 nodelay;
        # ... остальная конфигурация
    }
}
```

### 3. Защита API ключа

```bash
# Убедитесь что .env не доступен извне
sudo chmod 600 /home/storyapi/tales/python-api/.env
sudo chown storyapi:storyapi /home/storyapi/tales/python-api/.env
```

### 4. Регулярные обновления

```bash
# Создайте cron job для обновлений
sudo crontab -e
```

Добавьте:
```bash
# Обновление системы каждую неделю
0 2 * * 0 apt update && apt upgrade -y

# Обновление зависимостей Python каждый месяц
0 3 1 * * /home/storyapi/tales/python-api/venv/bin/pip install -r /home/storyapi/tales/python-api/requirements.txt --upgrade
```

## Мониторинг

### 1. Логирование

```bash
# Просмотр логов Python API
sudo tail -f /var/log/storyapi/error.log
sudo tail -f /var/log/storyapi/access.log

# Просмотр логов Nginx
sudo tail -f /var/log/nginx/error.log
sudo tail -f /var/log/nginx/access.log

# Просмотр логов PHP
sudo tail -f /var/log/php7.4-fpm.log
```

### 2. Мониторинг ресурсов

```bash
# Установка htop
sudo apt install htop -y

# Мониторинг
htop
```

### 3. Health checks

Создайте скрипт мониторинга:

```bash
sudo nano /usr/local/bin/check-story-health.sh
```

```bash
#!/bin/bash

API_URL="http://127.0.0.1:8000/health"
ALERT_EMAIL="admin@yourdomain.com"

response=$(curl -s -o /dev/null -w "%{http_code}" $API_URL)

if [ $response -ne 200 ]; then
    echo "Story API is DOWN! HTTP Status: $response" | mail -s "ALERT: Story API Down" $ALERT_EMAIL
    sudo supervisorctl restart storyapi
fi
```

```bash
sudo chmod +x /usr/local/bin/check-story-health.sh

# Добавьте в crontab
sudo crontab -e
```

```bash
*/5 * * * * /usr/local/bin/check-story-health.sh
```

### 4. Prometheus мониторинг (опционально)

Установите метрики в Python API:

```bash
pip install prometheus-client
```

Добавьте в `app/main.py`:

```python
from prometheus_client import Counter, Histogram, generate_latest
from prometheus_client import CONTENT_TYPE_LATEST

story_requests = Counter('story_requests_total', 'Total story requests')
story_duration = Histogram('story_generation_duration_seconds', 'Story generation duration')

@app.get("/metrics")
async def metrics():
    return Response(generate_latest(), media_type=CONTENT_TYPE_LATEST)
```

## Резервное копирование

### 1. Автоматическое резервное копирование

```bash
sudo nano /usr/local/bin/backup-story.sh
```

```bash
#!/bin/bash

BACKUP_DIR="/backup/story"
DATE=$(date +%Y%m%d_%H%M%S)

# Создание директории
mkdir -p $BACKUP_DIR

# Backup конфигурации
tar -czf $BACKUP_DIR/config_$DATE.tar.gz \
    /home/storyapi/tales/python-api/.env \
    /var/www/story-frontend/config \
    /etc/nginx/sites-available/storyapi \
    /etc/nginx/sites-available/story-frontend \
    /etc/supervisor/conf.d/storyapi.conf

# Backup кода
tar -czf $BACKUP_DIR/code_$DATE.tar.gz \
    /home/storyapi/tales \
    /var/www/story-frontend/modules/story

# Удаление старых backup (старше 30 дней)
find $BACKUP_DIR -name "*.tar.gz" -mtime +30 -delete

echo "Backup completed: $DATE"
```

```bash
sudo chmod +x /usr/local/bin/backup-story.sh

# Запуск каждую ночь в 3:00
sudo crontab -e
```

```bash
0 3 * * * /usr/local/bin/backup-story.sh >> /var/log/backup-story.log 2>&1
```

## Производительность

### 1. Оптимизация PHP-FPM

```bash
sudo nano /etc/php/7.4/fpm/pool.d/www.conf
```

```ini
pm = dynamic
pm.max_children = 50
pm.start_servers = 10
pm.min_spare_servers = 5
pm.max_spare_servers = 20
pm.max_requests = 500
```

### 2. Кеширование (опционально)

Установите Redis:

```bash
sudo apt install redis-server -y
sudo systemctl enable redis-server
```

Добавьте кеширование в Yii2:

```php
'components' => [
    'cache' => [
        'class' => 'yii\redis\Cache',
        'redis' => [
            'hostname' => 'localhost',
            'port' => 6379,
            'database' => 0,
        ],
    ],
],
```

## Проверка развертывания

```bash
# 1. Проверка Python API
curl https://api.yourdomain.com/health

# 2. Проверка фронтенда
curl -I https://yourdomain.com

# 3. Тестовая генерация
curl -X POST https://api.yourdomain.com/generate_story \
  -H "Content-Type: application/json" \
  -d '{"age": 7, "language": "ru", "characters": ["Колобок", "Лиса"]}'

# 4. Проверка статуса сервисов
sudo supervisorctl status storyapi
sudo systemctl status nginx
sudo systemctl status php7.4-fpm
```

## Обновление приложения

```bash
# 1. Остановка сервисов
sudo supervisorctl stop storyapi

# 2. Backup
/usr/local/bin/backup-story.sh

# 3. Обновление кода
cd /home/storyapi/tales
sudo -u storyapi git pull

# 4. Обновление зависимостей
cd python-api
sudo -u storyapi /home/storyapi/tales/python-api/venv/bin/pip install -r requirements.txt

# 5. Перезапуск
sudo supervisorctl start storyapi
sudo systemctl reload php7.4-fpm
sudo systemctl reload nginx

# 6. Проверка
curl https://api.yourdomain.com/health
```

## Troubleshooting

### API не отвечает

```bash
# Проверка статуса
sudo supervisorctl status storyapi

# Просмотр логов
sudo tail -100 /var/log/storyapi/error.log

# Перезапуск
sudo supervisorctl restart storyapi
```

### Проблемы с потоковой передачей

```bash
# Проверка Nginx конфигурации
sudo nginx -t

# Убедитесь что buffering отключен
grep -r "buffering off" /etc/nginx/
```

### Высокое потребление памяти

```bash
# Мониторинг
htop

# Уменьшение workers в Gunicorn
# Редактируйте /etc/supervisor/conf.d/storyapi.conf
# Измените -w 4 на -w 2
```

## Заключение

После выполнения всех шагов у вас будет:
- ✅ Защищенный Python API на HTTPS
- ✅ Yii2 фронтенд на HTTPS
- ✅ Автоматический перезапуск при сбоях
- ✅ Логирование и мониторинг
- ✅ Автоматическое резервное копирование
- ✅ SSL сертификаты с автообновлением
- ✅ Rate limiting для защиты от злоупотреблений

Ваше приложение готово к продакшн использованию! 🚀
