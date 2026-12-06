# Laravel eCommerce API

## Requirements

- PHP 8.5.0
- Composer 2.8.12
- Laravel 13.44.1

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

4. Create the environment file (PowerShell):

   ```powershell
   Copy-Item .env.example .env
   ```

5. Generate the application key:

   ```bash
   php artisan key:generate
   ```

6. Configure your database settings in `.env`, then run migrations:

   ```bash
   php artisan migrate
   ```

## Running the Application

Start the Laravel development server:

```bash
php artisan serve
```

The application will be available at:

`http://127.0.0.1:8000`

## Running Tests

Run the test suite:

```bash
php artisan test
```

## PHP Version

The project was developed using **PHP 8.5.0**.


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
