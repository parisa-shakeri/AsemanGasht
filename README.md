# AsemanGasht ✈️

**AsemanGasht** is a Laravel-based travel management web application designed to provide an administrative platform for managing travel-related information and reservations.

## 🚀 Overview

AsemanGasht is developed with Laravel and provides an admin panel for managing key travel operations, including flights, tours, and bookings.

The project is built with a structured database architecture, migrations, seeders, and role-related database models.

## ✨ Features

- Admin authentication
- Admin dashboard
- Flight management
- Tour management
- Booking management
- Role-based database structure
- Centralized application settings
- Database migrations and seeders
- Responsive frontend assets powered by Vite

## 🛠️ Tech Stack

| Technology | Usage |
|---|---|
| PHP 8.4+ | Backend |
| Laravel 13 | Web application framework |
| MySQL | Database |
| HTML / CSS / JavaScript | Frontend |
| Bootstrap 5 | UI framework |
| Vite | Asset bundling |
| Composer | PHP dependencies |
| NPM | Frontend dependencies |

## 📋 Requirements

Before installing the project, make sure you have:

- PHP 8.4 or compatible version
- Composer
- MySQL
- Node.js and NPM
- Git

## ⚙️ Installation

### 1. Clone the repository

```bash
git clone https://github.com/YOUR_USERNAME/AsemanGasht.git
cd AsemanGasht
```

### 2. Install PHP dependencies

```bash
composer install
```

### 3. Configure environment

```bash
copy .env.example .env
```

Update your `.env` file with your local database settings:

```env
APP_NAME=AsemanGasht
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=asemangasht
DB_USERNAME=root
DB_PASSWORD=
```

Create an empty MySQL database named `asemangasht` before running migrations.

### 4. Generate application key

```bash
php artisan key:generate
```

### 5. Run database migrations

```bash
php artisan migrate
```

### 6. Install frontend dependencies

```bash
npm install
npm run build
```

### 7. Run database seeders

```bash
php artisan db:seed
```

Seeders included in the project:

- RoleSeeder
- UserSeeder
- CatalogSeeder
- ReservationSeeder
- SettingsSeeder

Check `database/seeders/UserSeeder.php` for the configured initial user details, if provided.

### 8. Start the development server

```bash
php artisan serve
```

Open the application:

http://127.0.0.1:8000

Admin login:

http://127.0.0.1:8000/admin/auth/login

## 📁 Project Structure

```text
AsemanGasht/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   └── Models/
├── database/
│   ├── migrations/
│   └── seeders/
├── resources/
│   ├── js/
│   └── views/
├── routes/
│   └── web.php
├── public/
├── config/
├── composer.json
├── package.json
└── README.md
```

## 🔐 Security Notes

- Never commit your `.env` file.
- Do not publish database passwords, API keys, or administrator credentials.
- Use a separate database for development and production.
- Change default credentials before deploying the application.

## 🧑‍💻 Development

Contributions, suggestions, and improvements are welcome.

## 📄 License

This project is currently available for portfolio and educational purposes. Add a license file if you intend to distribute it under a specific open-source license.

---

**Developed as a Laravel travel management project — AsemanGasht.**