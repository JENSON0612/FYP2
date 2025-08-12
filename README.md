# FYP2 - Furniture Management System

A Laravel-based web application for managing furniture inventory and sales.

## Features

- Furniture inventory management
- User authentication and authorization
- Responsive web interface
- Database-driven architecture

## Technology Stack

- **Backend**: Laravel (PHP)
- **Frontend**: HTML, CSS, JavaScript
- **Database**: MySQL/PostgreSQL
- **Package Manager**: Composer

## Installation

1. Clone the repository:
```bash
git clone https://github.com/YOUR_USERNAME/REPO_NAME.git
cd FYP2
```

2. Install PHP dependencies:
```bash
composer install
```

3. Copy environment file:
```bash
cp .env.example .env
```

4. Configure your database in the `.env` file

5. Generate application key:
```bash
php artisan key:generate
```

6. Run database migrations:
```bash
php artisan migrate
```

7. Start the development server:
```bash
php artisan serve
```

## Environment Variables

Make sure to configure these in your `.env` file:
- `DB_CONNECTION`
- `DB_HOST`
- `DB_PORT`
- `DB_DATABASE`
- `DB_USERNAME`
- `DB_PASSWORD`

## Contributing

This is a Final Year Project (FYP2) for academic purposes.

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
