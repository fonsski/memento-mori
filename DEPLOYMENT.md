# Memento Mori - Deployment & Optimization Guide

## Development Setup

```bash
# Install dependencies
composer install
npm install

# Set up environment
cp .env.example .env
php artisan key:generate

# Database setup
php artisan migrate

# Run development server
php artisan serve

# Run tests
php artisan test
```

## Production Deployment

### 1. Environment Configuration

```bash
# Copy and configure .env for production
cp .env .env.production

# Set key if not already set
php artisan key:generate --env=production

# Important settings for production
APP_ENV=production
APP_DEBUG=false
LOG_CHANNEL=stack
SESSION_DRIVER=file
DB_CONNECTION=sqlite
CACHE_DRIVER=file
```

### 2. Performance Optimization

```bash
# Clear and cache configurations
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Publish optimized settings
php artisan optimize:publish

# Generate app manifest
php artisan storage:link
```

### 3. Asset Compilation (Optional)

For production, minify CSS and JavaScript:

```bash
# Minify for production
npm run production

# Or manually minify with a tool like terser:
# npx terser public/js/calculator.js -o public/js/calculator.min.js -c -m
# npx terser public/js/scenarios.js -o public/js/scenarios.min.js -c -m
```

Update layout to use minified versions:
```html
<script src="{{ asset('js/calculator.min.js') }}"></script>
<script src="{{ asset('js/scenarios.min.js') }}"></script>
```

### 4. Nginx Configuration

```nginx
server {
    listen 80;
    server_name memento-mori.example.com;

    root /var/www/memento-mori/public;
    index index.php;

    # Gzip compression
    gzip on;
    gzip_vary on;
    gzip_types text/plain text/css text/xml text/javascript 
               application/x-javascript application/json application/javascript;

    # Browser caching
    location ~* \.(js|css|png|jpg|jpeg|gif|ico|svg|woff|woff2)$ {
        expires 1y;
        add_header Cache-Control "public, immutable";
    }

    # PHP-FPM
    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    # Laravel routing
    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    # Security headers
    add_header X-Frame-Options "SAMEORIGIN" always;
    add_header X-Content-Type-Options "nosniff" always;
    add_header X-XSS-Protection "1; mode=block" always;
    add_header Referrer-Policy "no-referrer-when-downgrade" always;
}
```

### 5. Docker Deployment

Create `Dockerfile`:

```dockerfile
FROM php:8.2-fpm-alpine

RUN apk add --no-cache sqlite-libs

RUN docker-php-ext-install pdo pdo_sqlite

WORKDIR /app

COPY . .

RUN chmod -R 777 storage bootstrap/cache

CMD ["php-fpm"]
```

Create `docker-compose.yml`:

```yaml
version: '3.8'
services:
  app:
    build: .
    ports:
      - "9000:9000"
    volumes:
      - .:/app
    environment:
      APP_ENV: production
      APP_DEBUG: "false"

  web:
    image: nginx:alpine
    ports:
      - "80:80"
    volumes:
      - .:/app
      - ./nginx.conf:/etc/nginx/conf.d/default.conf
    depends_on:
      - app
```

Run with Docker:
```bash
docker-compose up -d
```

### 6. Security Best Practices

1. **Hide Laravel version** in `config/app.php`:
   ```php
   'debug_hide_key' => true,
   ```

2. **Set proper file permissions**:
   ```bash
   chmod -R 755 storage bootstrap/cache
   chmod -R 775 storage bootstrap/cache
   chown -R www-data:www-data storage bootstrap/cache
   ```

3. **Enable HTTPS** with Let's Encrypt:
   ```bash
   sudo apt install certbot python3-certbot-nginx
   sudo certbot --nginx -d memento-mori.example.com
   ```

4. **Rate limiting** (add to `routes/web.php`):
   ```php
   Route::middleware('throttle:60,1')->group(function () {
       Route::post('/calculator/step/*', ...);
   });
   ```

### 7. Monitoring & Logging

Configure logging in `config/logging.php` for production:

```php
'channels' => [
    'single' => [
        'driver' => 'single',
        'path' => storage_path('logs/laravel.log'),
        'level' => env('LOG_LEVEL', 'debug'),
    ],
],
```

Monitor with:
```bash
tail -f storage/logs/laravel.log
```

### 8. Database Backup

Schedule regular SQLite backups:

```bash
# In a cron job (runs daily)
0 2 * * * cp /var/www/memento-mori/database/database.sqlite /backups/db-$(date +\%Y\%m\%d).sqlite
```

### 9. CI/CD Pipeline

Example GitHub Actions workflow (`.github/workflows/deploy.yml`):

```yaml
name: Deploy

on:
  push:
    branches: [main]

jobs:
  deploy:
    runs-on: ubuntu-latest
    
    steps:
      - uses: actions/checkout@v2
      
      - name: Setup PHP
        uses: shivammathur/setup-php@v2
        with:
          php-version: '8.2'
      
      - name: Install dependencies
        run: composer install --no-dev --optimize-autoloader
      
      - name: Run tests
        run: php artisan test
      
      - name: Deploy
        run: |
          # SSH deploy script here
          ssh user@server 'cd /var/www/memento-mori && git pull && composer install --no-dev && php artisan migrate'
```

## Performance Metrics

Current optimizations in place:

- ✅ SQLite database (lightweight, no external service)
- ✅ File-based sessions (simple, fast)
- ✅ Blade template caching
- ✅ CSS organized with variables (efficient reuse)
- ✅ Minimal JavaScript (vanilla, no heavy frameworks)
- ✅ Responsive design (single layout)
- ✅ JSON config caching (in-memory after first load)

## Monitoring & Health Checks

Add a health check endpoint in `routes/web.php`:

```php
Route::get('/health', function () {
    return response()->json([
        'status' => 'ok',
        'environment' => app()->environment(),
        'timestamp' => now(),
    ]);
});
```

## Scalability Considerations

For future growth:

1. **Caching**: Add Redis for session/config caching
2. **CDN**: Use Cloudflare for static asset delivery
3. **Database**: If using MySQL instead of SQLite, add connection pooling
4. **Load Balancing**: Use multiple app servers with load balancer
5. **API**: Create `/api/*` endpoints for mobile apps

---

**Last Updated**: 2024-01-10
**Version**: 1.0
