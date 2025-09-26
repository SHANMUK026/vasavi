# 🚀 Quick Setup Guide (You have MySQL!)

Since you already have MySQL installed, you just need:

## What You Still Need:
1. **PHP** (to run Laravel)
2. **Composer** (to install dependencies)

## Option 1: Install XAMPP (Recommended - Easiest)

### Download XAMPP
- Go to: https://www.apachefriends.org/download.html
- Download Windows version
- Install with Apache, PHP, and phpMyAdmin
- **Skip MySQL** since you already have it

### After XAMPP Installation:
1. Open XAMPP Control Panel
2. Start **Apache** only (skip MySQL)
3. PHP will be available at: `C:\xampp\php\php.exe`

## Option 2: Install PHP Separately

### Download PHP
- Go to: https://windows.php.net/download/
- Download "Thread Safe" version
- Extract to: `C:\php\`
- Add `C:\php\` to Windows PATH

## Install Composer

### Download Composer
- Go to: https://getcomposer.org/download/
- Download "Composer-Setup.exe"
- Install and check "Add to PATH"

## Quick Test Commands

After installation, test in Command Prompt:

```cmd
php --version
composer --version
```

## Set Up the Application

Once PHP and Composer are working:

### 1. Install Dependencies
```cmd
composer install
```

### 2. Create .env File
Create `.env` file in project root:

```env
APP_NAME="Expense Tracker"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=expense_tracker
DB_USERNAME=root
DB_PASSWORD=your_mysql_password

JWT_SECRET=
JWT_TTL=60
JWT_REFRESH_TTL=20160
JWT_ALGO=HS256
JWT_BLACKLIST_ENABLED=true
JWT_BLACKLIST_GRACE_PERIOD=0
```

### 3. Generate Keys
```cmd
php artisan key:generate
php artisan jwt:secret
```

### 4. Create Database
Connect to your MySQL and create database:
```sql
CREATE DATABASE expense_tracker;
```

### 5. Run Migrations
```cmd
php artisan migrate
php artisan db:seed
```

### 6. Start Application
```cmd
php artisan serve
```

## Access Application
- Web: http://localhost:8000
- Login: http://localhost:8000/login

## Default Credentials
- Admin: admin@expensetracker.com / password
- User: john@example.com / password

## Which Option Do You Prefer?

**Option A**: Install XAMPP (includes PHP + Apache + phpMyAdmin)
**Option B**: Install PHP separately

Let me know which you'd prefer and I'll guide you through it!
