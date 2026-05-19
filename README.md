# Ecomsys Laravel Dashboard 2026

## Features

-  Custom authentication (register, login, logout)
-  Email verification
-  Password reset via email
-  User roles (Admin/User)
-  Profile management with avatar upload
-  Admin dashboard with user management
-  Session management (view and terminate user sessions)
-  Notification system
-  Multilingual support (RU/EN)
-  Real-time online users indicator
-  Modern UI with Tailwind CSS + Lucide icons
-  Responsive design

## Tech Stack

- Laravel 13.x
- PHP 8.5+
- SQLite / MySQL
- Tailwind CSS 4.x
- Alpine.js 3.x
- Lucide Icons

## Installation

```bash
git clone https://github.com/ecomsys/laravel-dashboard.git
cd laravel-dashboard
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate
composer run dev
```

## Задаем роль admin через Tinker
```bash
php artisan tinker
```

## Найди пользователя и измени роль

```bash
$user = App\Models\User::where('email', 'webpolka@gmail.com')->first();
$user->role = 'admin';
$user->save();
```

## Проверь, что роль изменилась:
```bash
$user->role;
```

## Выйди из Tinker
```bash
exit
```
