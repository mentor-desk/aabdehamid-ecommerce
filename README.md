# Ecommerce API

A Laravel-based eCommerce API.

## Requirements

- PHP 8.5
- Composer 2.8.12

## Installation

1. Clone the repository:

   ```bash
   git clone https://github.com/mentor-desk/aabdehamid-ecommerce.git
   ```

2. Navigate to the project directory:

   ```bash
   cd aabdehamid-ecommerce
   ```

3. Install dependencies:

   ```bash
   composer install
   ```

4. Create your environment file:

   ```bash
   cp .env.example .env
   ```

   On Windows PowerShell:

   ```powershell
   Copy-Item .env.example .env
   ```

5. Generate the application key:

   ```bash
   php artisan key:generate
   ```

6. Run migrations:

   ```bash
   php artisan migrate
   ```

## Running the Application

```bash
php artisan serve
```

Visit http://127.0.0.1:8000.

## Running Tests

```bash
php artisan test
```

## Versions

- Laravel: 13.44.1
- PHP: 8.5.0


## Database Setup

### Requirements
- MySQL 8.0 or later
- PHP and Composer

### 1. Create the database

Create a MySQL database named `shop`:

```sql
CREATE DATABASE shop
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;
```

### 2. Create a dedicated database user

Create a MySQL user and grant it access to the `shop` database:

```sql
CREATE USER 'shop_user'@'localhost'
IDENTIFIED BY 'YOUR_SECURE_PASSWORD';

GRANT ALL PRIVILEGES ON shop.* TO 'shop_user'@'localhost';
```

Replace `YOUR_SECURE_PASSWORD` with a strong password.

### 3. Configure environment variables

Copy `.env.example` to `.env`:

```bash
cp .env.example .env
```

Update the database settings in `.env`:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=shop
DB_USERNAME=shop_user
DB_PASSWORD=YOUR_SECURE_PASSWORD
```

### 4. Run database migrations

```bash
php artisan migrate
```

This creates the database tables required by the application.


## Product API

A simple Laravel REST API that exposes an in-memory product catalog. The API uses a `ProductCatalog` interface with an `InMemoryProductCatalog` implementation, registered through Laravel's service container.

**Base URL:** `http://127.0.0.1:8000/api`

### 1. Health Check

**Endpoint:** `GET /api/health`

Returns the application status and configured application name.

**Example request:**
```http
GET /api/health
Accept: application/json
```

**Example response — 200 OK:**
```json
{
    "status": "ok",
    "app": "Laravel"
}
```

### 2. List Products

**Endpoint:** `GET /api/products`

Returns all products in the in-memory catalog.

**Example request:**
```http
GET /api/products
Accept: application/json
```

**Example response — 200 OK:**
```json
[
    {
        "id": 1,
        "name": "Laptop",
        "price": 15000
    },
    {
        "id": 2,
        "name": "Keyboard",
        "price": 500
    },
    {
        "id": 3,
        "name": "Mouse",
        "price": 250
    }
]
```

### 3. Get a Product by ID

**Endpoint:** `GET /api/products/{id}`

Returns a single product matching the provided ID.

**Example request:**
```http
GET /api/products/1
Accept: application/json
```

**Example response — 200 OK:**
```json
{
    "id": 1,
    "name": "Laptop",
    "price": 15000
}
```

**Not-found example request:**
```http
GET /api/products/999
Accept: application/json
```

**Example response — 404 Not Found:**
```json
{
    "message": "Product not found"
}
```

### Implementation Notes

- Products are stored in memory; no database or Eloquent models are used.
- `ProductCatalog` defines the catalog contract.
- `InMemoryProductCatalog` provides the implementation.
- `AppServiceProvider` binds the interface to its implementation.
- `ProductController` receives the catalog through constructor dependency injection.
- API routes are named and registered under Laravel's `/api` prefix.
