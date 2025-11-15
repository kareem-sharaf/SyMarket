# Quick Setup Guide

## Prerequisites
- PHP 8.2+
- Composer
- Node.js & npm
- MySQL 8.0+

## Installation Steps

1. **Install Dependencies**
```bash
composer install
npm install
```

2. **Configure Environment**
```bash
cp .env.example .env
php artisan key:generate
```

Update `.env` with your database credentials:
```env
DB_DATABASE=symarket
DB_USERNAME=root
DB_PASSWORD=your_password
```

3. **Run Migrations**
```bash
php artisan migrate --seed
```

4. **Build Assets**
```bash
npm run dev
# Or for production: npm run build
```

5. **Start Server**
```bash
php artisan serve
```

Visit: `http://localhost:8000`

## Running the Scheduler

For automatic price updates, run:
```bash
php artisan schedule:work
```

Or set up a cron job:
```bash
* * * * * cd /path-to-project && php artisan schedule:run >> /dev/null 2>&1
```

## Default Login

After seeding:
- Email: `admin@example.com`
- Password: (check DatabaseSeeder or use Laravel authentication)

## Docker Alternative

```bash
docker-compose up -d
docker-compose exec app composer install
docker-compose exec app php artisan migrate --seed
```

Access at: `http://localhost:8000`

