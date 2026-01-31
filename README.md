# Shipment Tracker

A Laravel 12 web application for tracking shipments from origin to delivery.

## Requirements

- PHP 8.2+
- Composer
- Node.js 18+ & npm

## Setup

```bash
# 1. Clone
git clone <your-repo-url>.git
cd shipment-tracker

# 2. Install dependencies
composer install
npm install

# 3. Environment
cp .env.example .env
php artisan key:generate

# 4. Database (uses SQLite by default — no server needed)
php artisan migrate
php artisan db:seed

# 5. Start
npm run dev          # terminal 1
php artisan serve    # terminal 2
```

Open **http://localhost:8000** in your browser.

## Features

- **Shipment List** (`/shipments`) — paginated, searchable by tracking number.
- **Shipment Detail** (`/shipments/{id}`) — full sender/receiver info + status timeline with timestamps.

## Tech Stack

| Layer     | Technology                 |
| --------- | -------------------------- |
| Framework | Laravel 12                 |
| Language  | PHP 8.2+                   |
| Database  | SQLite (swappable)         |
| UI        | Bootstrap 5 via Laravel UI |
| ORM       | Eloquent                   |
