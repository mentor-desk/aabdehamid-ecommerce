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
