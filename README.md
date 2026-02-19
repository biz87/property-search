# Property Search

A Laravel application with a Vue.js frontend for searching property listings. Built as a test task demonstrating fullstack development with Laravel 12 and Vue 3.

## Tech Stack

- **Backend:** PHP 8.3, Laravel 12
- **Frontend:** Vue 3, Element Plus
- **Database:** MySQL 8

## Setup

```bash
# Clone the repository
git clone https://github.com/your-username/property-search.git
cd property-search

# Install dependencies
composer install

# Configure environment
cp .env.example .env
php artisan key:generate
```

Edit `.env` and set your database credentials:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=property_search
DB_USERNAME=root
DB_PASSWORD=
```

```bash
# Create the database
mysql -u root -p -e "CREATE DATABASE property_search;"

# Run migrations and seed data from CSV
php artisan migrate
php artisan db:seed
```

## Usage

```bash
php artisan serve
```

Open http://localhost:8000 in your browser.

## What's Inside

### API

`GET /api/properties` — search endpoint with optional filters:

| Parameter   | Type    | Description              |
|-------------|---------|--------------------------|
| `name`      | string  | Partial match (LIKE)     |
| `bedrooms`  | integer | Exact match              |
| `bathrooms` | integer | Exact match              |
| `storeys`   | integer | Exact match              |
| `garages`   | integer | Exact match              |
| `price_min` | integer | Minimum price (>=)       |
| `price_max` | integer | Maximum price (<=)       |

All parameters are optional and can be combined. Returns JSON.

**Examples:**

```
GET /api/properties                          — all properties
GET /api/properties?bedrooms=3               — 3-bedroom houses
GET /api/properties?bedrooms=4&bathrooms=2   — 4-bed, 2-bath
GET /api/properties?name=Vic                 — partial name match
GET /api/properties?price_min=300000&price_max=400000 — price range
```

### Frontend

- Vue 3 reactive search form with Element Plus UI components
- AJAX requests to the API
- Results rendered in a dynamic HTML table
- Loading spinner during search
- "No results" message when nothing matches

### Database

- Laravel migration creates the `properties` table
- Seeder reads `database/data/property-data.csv` and populates the table
- Source CSV included in the repository

## Project Structure

```
app/
  Http/Controllers/PropertyController.php  — API search logic
  Models/Property.php                      — Eloquent model
database/
  data/property-data.csv                   — source CSV data
  migrations/                              — properties table migration
  seeders/PropertySeeder.php               — CSV to database seeder
resources/
  views/search.blade.php                   — Vue.js frontend
routes/
  web.php                                  — routes (/ and /api/properties)
```
