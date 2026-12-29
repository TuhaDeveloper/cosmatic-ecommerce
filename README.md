# Cosmatic E-Commerce

A full Laravel e-commerce platform for a cosmetics business — storefront,
admin, POS, accounting and payments in one system.

## Tech Stack
- Laravel (PHP, Blade)
- Tailwind CSS
- Vite
- SSLCommerz payment gateway
- Queues + SMTP email

## Features
- Cash-on-delivery (COD) order flow with accounting entries
- Order return management system
- POS (point of sale) module
- Chart of accounts / journal integration, salary journal
- Banner management
- SSLCommerz online payments
- Caching and performance optimisation for home page / top-selling products

## Getting Started
```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```
