# 🛠️ Complete Installation Guide for Expense Tracker

## What You Need to Install

1. **XAMPP** - Contains PHP, MySQL, and Apache web server
2. **Composer** - PHP dependency manager
3. **MySQL Workbench** - Database management tool (optional but recommended)

## Step 1: Install XAMPP

### Download XAMPP
1. Go to: https://www.apachefriends.org/download.html
2. Download the **Windows** version (usually around 150MB)
3. Choose the latest version with PHP 8.1+ (recommended)

### Install XAMPP
1. Run the downloaded installer as Administrator
2. Select these components:
   - ✅ Apache
   - ✅ MySQL
   - ✅ PHP
   - ✅ phpMyAdmin
   - ✅ FileZilla (optional)
3. Choose installation directory: `C:\xampp\` (recommended)
4. Complete the installation

### Start XAMPP Services
1. Open **XAMPP Control Panel**
2. Click **Start** next to:
   - Apache
   - MySQL
3. Both should show green "Running" status

## Step 2: Install Composer

### Download Composer
1. Go to: https://getcomposer.org/download/
2. Click **"Composer-Setup.exe"** for Windows
3. Download the installer

### Install Composer
1. Run the Composer installer
2. It should automatically detect PHP at: `C:\xampp\php\php.exe`
3. If not detected, browse to: `C:\xampp\php\php.exe`
4. Complete the installation
5. **Important**: Check "Add to PATH" during installation

## Step 3: Install MySQL Workbench (Optional)

### Download MySQL Workbench
1. Go to: https://dev.mysql.com/downloads/workbench/
2. Download the Windows version
3. Install with default settings

## Step 4: Verify Installation

Open **Command Prompt** (cmd) and test:

```cmd
php --version
composer --version
```

Both commands should show version information.

## Step 5: Set Up the Expense Tracker

### 1. Navigate to Project Directory
```cmd
cd C:\Users\shhan\OneDrive\Desktop\Vas\expense-tracker
```

### 2. Install Dependencies
```cmd
composer install
```

### 3. Create Environment File
Create a file named `.env` in the project root with this content:

```env
APP_NAME="Expense Tracker"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost

LOG_CHANNEL=stack
LOG_DEPRECATIONS_CHANNEL=null
LOG_LEVEL=debug

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=expense_tracker
DB_USERNAME=root
DB_PASSWORD=

BROADCAST_DRIVER=log
CACHE_DRIVER=file
FILESYSTEM_DISK=local
QUEUE_CONNECTION=sync
SESSION_DRIVER=file
SESSION_LIFETIME=120

MEMCACHED_HOST=127.0.0.1

REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379

MAIL_MAILER=smtp
MAIL_HOST=mailpit
MAIL_PORT=1025
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS="hello@example.com"
MAIL_FROM_NAME="${APP_NAME}"

AWS_ACCESS_KEY_ID=
AWS_SECRET_ACCESS_KEY=
AWS_DEFAULT_REGION=us-east-1
AWS_BUCKET=
AWS_USE_PATH_STYLE_ENDPOINT=false

PUSHER_APP_ID=
PUSHER_APP_KEY=
PUSHER_APP_SECRET=
PUSHER_HOST=
PUSHER_PORT=443
PUSHER_SCHEME=https
PUSHER_APP_CLUSTER=mt1

VITE_PUSHER_APP_KEY="${PUSHER_APP_KEY}"
VITE_PUSHER_HOST="${PUSHER_HOST}"
VITE_PUSHER_PORT="${PUSHER_PORT}"
VITE_PUSHER_SCHEME="${PUSHER_SCHEME}"
VITE_PUSHER_APP_CLUSTER="${PUSHER_APP_CLUSTER}"

# JWT Configuration
JWT_SECRET=
JWT_TTL=60
JWT_REFRESH_TTL=20160
JWT_ALGO=HS256
JWT_BLACKLIST_ENABLED=true
JWT_BLACKLIST_GRACE_PERIOD=0
```

### 4. Generate Application Key
```cmd
php artisan key:generate
```

### 5. Generate JWT Secret
```cmd
php artisan jwt:secret
```

### 6. Create Database
1. Open **phpMyAdmin** from XAMPP Control Panel
2. Go to: http://localhost/phpMyAdmin
3. Click **"New"** in the left sidebar
4. Database name: `expense_tracker`
5. Click **"Create"**

### 7. Run Database Migrations
```cmd
php artisan migrate
```

### 8. Seed Database with Sample Data
```cmd
php artisan db:seed
```

### 9. Start the Application
```cmd
php artisan serve
```

## Step 6: Access the Application

Open your web browser and go to:
- **Main Page**: http://localhost:8000
- **Login Page**: http://localhost:8000/login
- **Dashboard**: http://localhost:8000/dashboard

## Default Login Credentials

### Admin User
- **Email**: admin@expensetracker.com
- **Password**: password

### Regular Users
- **Email**: john@example.com
- **Password**: password
- **Email**: jane@example.com
- **Password**: password

## Troubleshooting

### PHP Not Found
- Make sure XAMPP is installed and running
- Add `C:\xampp\php` to your Windows PATH
- Restart Command Prompt

### Composer Not Found
- Reinstall Composer and make sure "Add to PATH" is checked
- Restart Command Prompt

### Database Connection Error
- Make sure MySQL is running in XAMPP Control Panel
- Check database credentials in .env file
- Verify database exists in phpMyAdmin

### Permission Issues
- Run Command Prompt as Administrator
- Make sure storage directories are writable

## What's Next?

Once everything is running:
1. **Test the Web Interface**: Login and add some expenses
2. **Test the API**: Use tools like Postman to test API endpoints
3. **Customize**: Modify categories, add users, etc.
4. **Deploy**: When ready, deploy to a production server

## Quick Commands Reference

```cmd
# Start XAMPP services
# (Use XAMPP Control Panel)

# Install dependencies
composer install

# Generate keys
php artisan key:generate
php artisan jwt:secret

# Database operations
php artisan migrate
php artisan db:seed

# Start server
php artisan serve

# Clear cache (if needed)
php artisan config:clear
php artisan cache:clear
```

## Support

If you encounter issues:
1. Check XAMPP Control Panel - are Apache and MySQL running?
2. Verify PHP and Composer are in PATH
3. Check the Laravel logs in `storage/logs/`
4. Make sure the database exists and is accessible

Happy coding! 🎉
