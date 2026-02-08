# Shop - Laravel E-commerce Application

A Laravel 11 e-commerce application with customer authentication and admin backend.

## Features

- **Public Home Page**: Browse products
- **Customer Authentication**: Register, login, view order history
- **Admin Backend**: Manage products and categories
- **Role-based Access**: Admins have full backend access

## Requirements

- PHP 8.2+
- Composer
- Node.js & NPM

## Installation

1. **Install PHP dependencies:**
   ```bash
   cd shop
   composer install
   ```

2. **Generate application key:**
   ```bash
   php artisan key:generate
   ```

3. **Run migrations and seed the database:**
   ```bash
   php artisan migrate --seed
   ```

4. **Create storage link for uploaded images:**
   ```bash
   php artisan storage:link
   ```

5. **Install Node dependencies and build assets:**
   ```bash
   npm install
   npm run build
   ```

6. **Start the development server:**
   ```bash
   php artisan serve
   ```

7. **Visit** `http://localhost:8000`

## Default Admin Credentials

- **Email:** admin@example.com
- **Password:** password

## Directory Structure

```
app/
├── Http/Controllers/
│   ├── HomeController.php       # Public product listing
│   ├── OrderController.php      # Customer order history
│   └── Admin/                   # Admin controllers
├── Models/                      # Eloquent models
└── Http/Middleware/
    └── AdminMiddleware.php      # Admin access control

resources/views/
├── home.blade.php               # Public home page
├── orders/                      # Customer order views
└── admin/                       # Admin panel views
```

## Routes

| Route | Description |
|-------|-------------|
| `/` | Home page with products |
| `/login` | Customer login |
| `/register` | Customer registration |
| `/orders` | Customer order history |
| `/admin` | Admin dashboard |
| `/admin/products` | Manage products |
| `/admin/categories` | Manage categories |

## Development

For development with hot reloading:

```bash
npm run dev
```

## License

MIT License
