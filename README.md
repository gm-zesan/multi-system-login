# Multi-System Login Project

A Laravel-based multi-system authentication solution that enables seamless login between two separate applications using API token authentication. This project demonstrates single sign-on (SSO) functionality where users can authenticate in one system and automatically gain access to another system.

## 🚀 Project Overview

This project consists of two Laravel applications:

1. **Software App** - Primary authentication system that generates login tokens
2. **Website App** - Secondary system that accepts and validates tokens for automatic login

### Key Features

- 🔐 **Single Sign-On (SSO)** - Login once, access multiple systems
- 🎫 **Token-based Authentication** - Secure API token exchange using Laravel Sanctum
- 🔄 **Auto Login/Logout** - Seamless user experience across systems
- 👤 **User Synchronization** - Automatic user creation and data sync


## 🔧 Technology Stack

- **Framework**: Laravel 12.x
- **PHP**: ^8.2
- **Authentication**: Laravel Breeze + Sanctum
- **Database**: MySQL

## 📋 Prerequisites

Before installing this project, ensure you have the following installed:

- PHP 8.2 or higher
- Composer
- Node.js (v16 or higher)
- npm or yarn
- Git

## 🚀 Installation & Setup

### 1. Clone the Repository

```bash
git clone https://github.com/gm-zesan/multi-system-login.git
cd multi-system-login
```

### 2. Setup Software App (Primary System)

```bash
cd software-app

# Install PHP dependencies
composer install

# Install Node.js dependencies
npm install

# Copy environment file
copy .env.example .env

# Generate application key
php artisan key:generate

# Create SQLite database (or configure MySQL in .env)
php artisan migrate

# Build frontend assets
npm run build
```

### 3. Setup Website App (Secondary System)

```bash
cd ../website-app/website-app

# Install PHP dependencies
composer install

# Install Node.js dependencies
npm install

# Copy environment file
copy .env.example .env

# Generate application key
php artisan key:generate

# Create SQLite database (or configure MySQL in .env)
php artisan migrate

# Build frontend assets
npm run build
```

### 4. Configure Environment Variables

#### Software App `.env`:
```env
APP_NAME="Software App"
APP_URL=https://soft-app.deshicreative.com


DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=soft_app
DB_USERNAME=root
DB_PASSWORD=

SANCTUM_STATEFUL_DOMAINS=soft-app.deshicreative.com,web-app.deshicreative.com
```

#### Website App `.env`:
```env
APP_NAME="Website App"
APP_URL=https://web-app.deshicreative.com

DB_CONNECTION=mysql
DB_HOST=160.30.208.11
DB_DATABASE=web_app
DB_USERNAME=root
DB_PASSWORD=

SANCTUM_STATEFUL_DOMAINS=soft-app.deshicreative.com,web-app.deshicreative.com
```

## 🏃‍♂️ Running the Applications

### Development Mode

#### Software App:
```bash
cd software-app

# Start the development server
php artisan serve --port=8000

```

#### Website App:
```bash
cd website-app/website-app

# Start the development server
php artisan serve --port=8001

```

**Task Assessment Project**  
*Multi-System Login Implementation*

---
