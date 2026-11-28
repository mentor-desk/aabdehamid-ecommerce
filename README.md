# Ecommerce API

A Laravel-based eCommerce API.

Application Name ................................................................................................................. Ecommerce API  
Laravel Version ........................................................................................................................ 13.44.1  
PHP Version .............................................................................................................................. 8.5.0  
Composer Version ........................................................................................................................ 2.8.12

## Requirements

- PHP 8.5
- Composer
- Database (if required by the application)

## Installation

1. Clone the repository:

   ```bash
   git clone <repository-url>
   ```

2. Navigate to the project directory:

   ```bash
   cd C:\Users\Ahmed\PhpstormProjects\laravel project\my-project
   ```

3. Install PHP dependencies:

   ```bash
   composer install
   ```

4. Create your environment configuration:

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

6. Configure your database settings in `.env` if needed.

7. Run database migrations if required:

   ```bash
   php artisan migrate
   ```

## Running the Application

Start the Laravel development server:

```bash
php artisan serve
```

The application will be available at:

http://127.0.0.1:8000

## Running Tests

Execute the test suite:

```bash
php artisan test
```
