# Login-Registration-Dashboard

A Laravel-based Login and Registration Management System with cookie-based authentication.

## Features

- User Registration
- User Login with Cookie-based Authentication
- View All Users
- Protected Dashboard Access
- User Logout
- Session Management using JSON files

## API Endpoints

### 1. Register User
```
POST /api/register
Content-Type: application/json

{
  "name": "John Doe",
  "email": "john@example.com",
  "password": "password123"
}
```

### 2. Get All Users
```
GET /api/users
```

### 3. Login User
```
POST /api/login
Content-Type: application/json

{
  "email": "john@example.com",
  "password": "password123"
}
```

### 4. Access Dashboard (Protected)
```
GET /api/dashboard
Cookie: session_token=<token>
```

### 5. Logout User
```
POST /api/logout
Cookie: session_token=<token>
```

## Installation

1. Clone the repository
```bash
git clone https://github.com/asadsirazi/login-registration-dashboard.git
cd login-registration-dashboard
```

2. Install dependencies
```bash
composer install
```

3. Create environment file
```bash
copy .env.example .env
```

4. Generate application key
```bash
php artisan key:generate
```

5. Start the development server
```bash
php artisan serve
```

## Storage

- **users.json** - Stores user data
- **sessions.json** - Stores session tokens

## Technologies Used

- Laravel 11
- PHP 8.2+
- Cookie-based Authentication
- JSON File Storage
