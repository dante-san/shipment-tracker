# Shipment Tracker

Laravel 12 application for tracking shipments with status timeline.

## Requirements

- PHP 8.2+
- Composer
- Node.js 18+
- npm

## Installation

```bash
# Clone and install
git clone https://github.com/dante-san/shipment-tracker.git
cd shipment-tracker
composer install
npm install

# Setup environment
cp .env.example .env
php artisan key:generate

# Database (SQLite)
touch database/database.sqlite
php artisan migrate
php artisan db:seed

# Start
npm run dev          # Terminal 1 - keep running
php artisan serve    # Terminal 2
```

Open http://localhost:8000

## Features

**Page 1: Shipment List** (`/shipments`)

- Paginated table (15 per page)
- Search by tracking number
- Click tracking number to view details

**Page 2: Shipment Detail** (`/shipments/{id}`)

- Sender/receiver information
- Status timeline with timestamps and locations

## Database

**shipments** table:

- tracking_number, sender/receiver info, destination_city, status, shipment_date

**status_logs** table:

- shipment_id (FK), status, location, timestamps

Status flow: Pending → In Transit → Delivered

## Tech Stack

Laravel 12 | PHP 8.2 | SQLite | Bootstrap 5 | Blade Templates

---

Seeded with 50 sample shipments for testing.
