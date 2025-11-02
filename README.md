# Wholesale B2B Backend (Laravel 10)

This repository contains a Laravel 10 backend tailored for a wholesale B2B catalogue inspired by [electricbasket.in](https://electricbasket.in). It exposes REST APIs, an authenticated Jetstream + Livewire admin panel, and supporting infrastructure (mailers, seed data, scheduler) for managing categories, brands, products, and customer enquiries.

## Features

- **Authentication:** Laravel Jetstream (Livewire stack) with Sanctum for API token protection. User roles (`admin`, `sales`, `viewer`) control access throughout the UI and API.
- **Catalogue Management:** CRUD for nested categories, brands (with logos), and products (rich specs, multiple images, featured flag, publish workflow).
- **Enquiry Workflow:** Public API for ?Enquire Now? submissions, automatic email notifications, Livewire admin tooling to triage enquiries, and a daily SLA reminder command.
- **API Layer:** Versioned routes under `/api` for catalogue browsing and protected admin endpoints.
- **Email Templates:** Markdown mailables for new enquiries and SLA reminders ready for SMTP configuration.
- **Scheduling:** Artisan command `app:send-enquiry-reminders` scheduled daily at 09:00 (configurable via cron) to nudge on ageing enquiries.
- **Seed Data:** Factories and seeders populate realistic demo content (admin users, catalogue tree, products with images, enquiries).

## Tech Stack

- PHP 8.3, Laravel 10
- MySQL (or SQLite for local dev)
- Jetstream (Livewire), Tailwind CSS, Alpine.js
- Laravel Sanctum for API auth
- Mail via SMTP (configurable)
- Scheduler + cron friendly (no queues required)

## Getting Started

### Requirements

- PHP 8.2+
- Composer
- Node.js & npm (for asset rebuilds, optional once built)
- MySQL (or configure SQLite)

### Installation

```bash
composer install
npm install
npm run build   # already built in repo but rebuild after tailoring assets
cp .env.example .env
php artisan key:generate
php artisan storage:link
```

Update `.env` with database, mail, and application details:

```dotenv
APP_URL=https://your-domain.com
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=wholesale
DB_USERNAME=homestead
DB_PASSWORD=secret

MAIL_MAILER=smtp
MAIL_HOST=smtp.yourprovider.com
MAIL_PORT=587
MAIL_USERNAME=...
MAIL_PASSWORD=...
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=notifications@your-domain.com
MAIL_FROM_NAME="Wholesale B2B"

ENQUIRY_NOTIFICATION_EMAILS="admin@your-domain.com,sales@your-domain.com"
ENQUIRY_SLA_REMINDER_EMAILS="sales@your-domain.com"
ENQUIRY_SLA_DAYS=3
```

### Database & Seed Data

```bash
php artisan migrate --seed
```

Seeder creates:

- `admin@example.com` (role `admin`, password `password`)
- `sales@example.com` (role `sales`, password `password`)
- Sample catalogue tree, brands, products (with placeholder images under `storage/app/public/product-images`)
- Sample enquiries across different statuses

### Running the App

```bash
php artisan serve
```

Visit `http://localhost:8000/login` and sign in with seeded credentials to access the admin dashboard. Admin menu links appear based on role.

### Scheduler & Cron

Add the following cron entry to execute reminders (adjust PHP path as needed):

```
* * * * * php /path/to/artisan schedule:run >> /dev/null 2>&1
```

`app:send-enquiry-reminders` runs daily at 09:00 (configurable via `config/enquiries.php`).

### API Overview

Public endpoints:

- `GET /api/categories` ? nested category tree
- `GET /api/brands` ? active brands
- `GET /api/products` ? catalogue with filters (`search`, `category`, `brand`, `price_min`, `price_max`, `featured`)
- `GET /api/products/{id|slug}` ? product detail (published only)
- `POST /api/enquiries` ? submit enquiry (`name`, `email`, optional `product_id` or `product_slug`)

Protected endpoints (Sanctum + role middleware):

- `api/admin/categories`, `api/admin/brands`, `api/admin/products` ? full CRUD (admin only)
- `api/admin/enquiries` ? list & update enquiries (admin + sales)

Refer to `routes/api.php` for complete definitions.

### Admin Livewire Pages

- `/admin/products` ? list, filter, feature toggle, soft delete/restore
- `/admin/products/create` ? create product (spec builder, multi-image upload)
- `/admin/products/{product}/edit` ? edit existing product
- `/admin/categories` ? nested category management
- `/admin/brands` ? brand CRUD (logo upload)
- `/admin/enquiries` ? triage board, status transitions, modal detail view

### Deployment Notes

- On shared hosting, move Laravel?s `public` directory contents into your document root (`public_html`) and adjust paths in the copied `index.php` to point to the framework directories (`require __DIR__.'/../vendor/autoload.php';`).
- Ensure `storage`, `bootstrap/cache`, and `public_html/storage` symlink are writable.
- Configure `.env` with production DB and SMTP credentials.
- Set up cron for scheduler as above.
- Optionally run `php artisan config:cache` and `php artisan route:cache` post deployment.

## Tests

This starter does not include automated tests yet. Recommended next steps:

- Feature tests for enquiry submission & notifications
- Livewire interaction tests for admin modules
- API contract tests (Laravel HTTP Tests + Sanctum)

## License

This project is provided as a starting point for wholesale B2B back-office systems. Adapt and extend to fit your deployment requirements.
