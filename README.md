# MarketHub Backend

Laravel REST API backend for the **MarketHub Product Management System**.

## Project Overview

MarketHub is a product management system developed using Laravel for the backend and React for the frontend. It provides product management, user authentication, and role-based authorization.

## Technologies Used

- Laravel 12
- PHP
- MySQL
- Laravel Sanctum
- REST API
- Git and GitHub

## Features

### 1. Authentication
- User registration
- User login
- User logout
- Password hashing
- Token-based authentication using Laravel Sanctum

### 2. Authorization
- Guest users cannot access protected product endpoints.
- Regular users can view products.
- Admin users can create, update, and delete products.
- Unauthorized actions return appropriate HTTP status codes.

### 3. Product Management
- View all products
- View a specific product
- Add new products (Admin only)
- Update existing products (Admin only)
- Delete products (Admin only)

### 4. Database Management
- MySQL database integration
- Laravel migrations and models
- Database relationships

## API Endpoints

### Authentication

| Method | Endpoint | Description |
|---|---|---|
| POST | `/api/register` | Register a new user |
| POST | `/api/login` | Login |
| POST | `/api/logout` | Logout (Authentication required) |

### Products

| Method | Endpoint | Access |
|---|---|---|
| GET | `/api/products` | Authenticated users |
| GET | `/api/products/{id}` | Authenticated users |
| POST | `/api/products` | Admin only |
| PUT | `/api/products/{id}` | Admin only |
| PATCH | `/api/products/{id}` | Admin only |
| DELETE | `/api/products/{id}` | Admin only |

**Note:** Protected endpoints require a valid Sanctum Bearer Token.

## Installation and Setup

### 1. Clone the Repository

```bash
git clone https://github.com/Jhonp4ul/MarketHub-backend.git
```

### 2. Open the Project Folder

```bash
cd MarketHub-backend
```

### 3. Install Dependencies

```bash
composer install
```

### 4. Configure Environment

Copy `.env.example` and rename the copy to `.env`.

Update your database settings:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=market_hub
DB_USERNAME=root
DB_PASSWORD=
```

Use your actual MySQL database name and credentials.

### 5. Generate Application Key

```bash
php artisan key:generate
```

### 6. Run Database Migrations

```bash
php artisan migrate
```

### 7. Start the Laravel Server

```bash
php artisan serve
```

The backend will be available at:

`http://127.0.0.1:8000`

## Testing

The API endpoints can be tested using Postman.

Tested functionalities include:

- User registration and login
- Authentication and token validation
- Guest access restrictions
- Regular user authorization
- Admin product creation
- Admin product updating
- Admin product deletion
- User logout and token invalidation

## Security

- Passwords are securely hashed.
- Laravel Sanctum handles API token authentication.
- Admin middleware restricts sensitive product operations.
- Environment files and secret credentials should not be uploaded to GitHub.

## GitHub Repository

**Backend Repository:**  
https://github.com/Jhonp4ul/MarketHub-backend

**Frontend Repository:**  
https://github.com/Jhonp4ul/MarketHub-frontend

## Project Purpose

This project demonstrates full-stack web development concepts, including REST API development, database integration, authentication, authorization, and Git version control.