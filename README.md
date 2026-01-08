# URL Shortener Service

This project is a multi-company URL shortener service built using Laravel as part of a backend assignment.

## Tech Stack

- PHP 8.2
- Laravel 10
- MySQL
- Laravel Jetstream
- Spatie Laravel Permission

---

## Installation

### Clone Repository
git clone <repository-url>

### Install Dependencies
composer install

### Environment Setup
cp .env.example .env
php artisan key:generate

### Run Migrations & Seeders
php artisan migrate --seed

### Start Server
php artisan serve