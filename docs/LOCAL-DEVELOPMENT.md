# Backend Development Guide

## Requirements
- PHP version compatible with composer.json
- Composer
- Database server supported by the Laravel configuration

## Installation

1. Install dependencies:

   composer install

2. Create environment configuration:

   Copy-Item .env.example .env

3. Generate application key:

   php artisan key:generate

4. Configure database credentials in .env.

5. Run database migrations:

   php artisan migrate

6. Start development server:

   php artisan serve

## Testing

Run the automated test suite:

   php artisan test

Check available routes:

   php artisan route:list --path=api

## Code Quality

Check application routes and configuration before submitting changes.
Run tests after modifying controllers, models, middleware, or API resources.
