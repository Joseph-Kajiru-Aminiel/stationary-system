# JK Stationary System

A complete business management system and online storefront for a stationery shop, built with Laravel. It combines a public shop where customers can browse, order and track purchases with an internal panel for admins, cashiers and stock keepers.

## Features

### Public storefront
- Home page with categories, best sellers and promotional banners
- Product catalogue with product detail pages
- Shopping cart and checkout
- Order tracking
- About, Services and Contact pages
- SEO-ready (sitemap and robots.txt)

### Admin panel
- Dashboard with sales and stock statistics and charts
- Product management (images, SKU, buying and selling prices, stock, minimum stock, offers)
- Order management with PDF order documents
- Staff user management (activate or deactivate accounts, forced password change on first login)
- Shop settings

### Cashier panel
- Point-of-sale workflow for recording sales
- Payment recording
- Customer debts tracking

### Stock panel
- Stock levels and stock movements
- Purchases from suppliers
- Low-stock notifications

### Security and auditing
- Role-based access control (admin, cashier, stock) using Spatie Laravel Permission
- Policies for products, sales and stock
- Audit log of important actions
- Middleware that blocks inactive staff and enforces password change

## Tech Stack

- Laravel (PHP)
- MySQL
- Laravel Breeze (Blade)
- Tailwind CSS and Vite
- Spatie Laravel Permission
- Swahili language files (`lang/sw`)

## Getting Started

### Requirements

- PHP 8.2 or higher
- Composer
- MySQL
- Node.js and npm

### Installation

```bash
git clone https://github.com/Joseph-Kajiru-Aminiel/stationary-system.git
cd stationary-system
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Set your database details in `.env`:

```env
DB_DATABASE=stationary
DB_USERNAME=root
DB_PASSWORD=
```

Then run:

```bash
php artisan migrate --seed
npm run build
php artisan serve
```

Open `http://127.0.0.1:8000` in your browser.

### Running tests

```bash
php artisan test
```

## User Roles

| Role | Access |
|------|--------|
| Admin | Full access: dashboard, products, orders, staff, settings |
| Cashier | Sales, payments and customer debts |
| Stock | Stock levels, movements and purchases |

See [ROLES.md](ROLES.md) for the full permission matrix.

## Demo Accounts

Demo accounts are created by the database seeder. Check `database/seeders/DatabaseSeeder.php` for the emails, and change all default passwords before using the system in production.

## Screenshots

_Add screenshots here: storefront home, product page, admin dashboard, cashier panel._

## Author

**Joseph Kajiru Aminiel** (Jk_developer)
GitHub: [Joseph-Kajiru-Aminiel](https://github.com/Joseph-Kajiru-Aminiel)
Email: josephkajiru44@gmail.com