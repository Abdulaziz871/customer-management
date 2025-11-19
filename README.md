# Customer Management System

A comprehensive customer management system built with Laravel 11, featuring CRUD operations, data filtering, and a modern responsive UI.

## Features

- Complete CRUD Operations: Create, Read, Update, and Delete customer records
- 100 Fake Data Records: Pre-populated with realistic customer data using Laravel Faker
- Advanced Filtering by Gender (Male/Female) and Birthday (Customers born after 2000)
- Modern UI Design with Bootstrap 5.3.2 and Font Awesome 6.5.1 icons
- Custom color palette
- Responsive design
- Pagination: 10 records per page
- MVC Architecture

## Installation

1. Clone the repository
2. Run: composer install
3. Copy .env.example to .env
4. Run: php artisan key:generate
5. Configure database in .env
6. Run: php artisan migrate:fresh --seed
7. Run: php artisan serve
8. Visit: http://127.0.0.1:8000

## Database Schema

Table: customers
- id, name, email, address, phoneNumber, gender, birthday, timestamps

## Built with Laravel 11
