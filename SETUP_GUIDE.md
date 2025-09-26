# 🚀 Expense Tracker - Setup Guide

## Prerequisites
- PHP 8.1+ (You have PHP 8.2.12 installed)
- Composer
- MySQL
- Laravel CLI (optional)

## Step-by-Step Setup

### 1. Set up PHP PATH (if not already done)
Since PHP is not in your PATH, you need to add it. Based on your image, PHP is installed but not accessible.

**Option A: Add PHP to PATH**
1. Find your PHP installation directory (usually `C:\xampp\php` or `C:\php`)
2. Add it to your Windows PATH environment variable
3. Restart PowerShell/Command Prompt

**Option B: Use full path to PHP**
Instead of `php`, use the full path like:
```
C:\xampp\php\php.exe
```

### 2. Install Dependencies
```bash
composer install
```

### 3. Create Environment File
Create a `.env` file in the project root with this content:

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
```bash
php artisan key:generate
```

### 5. Generate JWT Secret
```bash
php artisan jwt:secret
```

### 6. Create Database
Open MySQL Workbench or command line and create the database:
```sql
CREATE DATABASE expense_tracker;
```

### 7. Update Database Credentials
Edit your `.env` file and update:
```env
DB_USERNAME=your_mysql_username
DB_PASSWORD=your_mysql_password
```

### 8. Run Migrations
```bash
php artisan migrate
```

### 9. Seed Database
```bash
php artisan db:seed
```

### 10. Start Development Server
```bash
php artisan serve
```

## Alternative Commands (if PHP not in PATH)

If PHP is not in your PATH, use the full path:

```bash
# Instead of: php artisan key:generate
C:\xampp\php\php.exe artisan key:generate

# Instead of: php artisan migrate
C:\xampp\php\php.exe artisan migrate

# Instead of: php artisan serve
C:\xampp\php\php.exe artisan serve
```

## Access the Application

Once the server is running:
- **Web Interface**: http://localhost:8000
- **API Base**: http://localhost:8000/api/

## Default Login Credentials

### Admin User
- **Email**: admin@expensetracker.com
- **Password**: password
- **Role**: Admin

### Regular Users
- **Email**: john@example.com
- **Password**: password
- **Role**: User

- **Email**: jane@example.com
- **Password**: password
- **Role**: User

## Testing the API

### 1. Login to get JWT token
```bash
curl -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@expensetracker.com","password":"password"}'
```

### 2. Use the token for API calls
```bash
curl -X GET http://localhost:8000/api/expenses \
  -H "Authorization: Bearer YOUR_JWT_TOKEN"
```

## Troubleshooting

### PHP Not Found
- Make sure PHP is installed and in your PATH
- Use full path to PHP executable
- Restart your terminal after adding PHP to PATH

### Database Connection Issues
- Verify MySQL is running
- Check database credentials in .env
- Ensure the database exists

### Permission Issues
- Make sure storage and bootstrap/cache directories are writable
- Run: `php artisan storage:link` if needed

### Composer Issues
- Make sure Composer is installed
- Run: `composer install --no-dev` for production

## Features Available

✅ **JWT Authentication** - Secure token-based auth  
✅ **Multi-User Roles** - Admin and User roles  
✅ **Expense Management** - Full CRUD operations  
✅ **Category System** - Predefined expense categories  
✅ **Export Functionality** - CSV, PDF, Excel exports  
✅ **Admin Panel** - User and system management  
✅ **RESTful API** - Complete API for mobile apps  
✅ **AJAX Interface** - Dynamic web interface  
✅ **Background Jobs** - Queue system for reports  
✅ **Statistics Dashboard** - Real-time analytics  

## Next Steps

1. **Customize Categories**: Edit `database/seeders/ExpenseCategorySeeder.php`
2. **Add More Users**: Use the registration API or create manually
3. **Configure Email**: Update mail settings in .env for notifications
4. **Deploy**: Configure for production deployment
5. **Mobile App**: Use the API endpoints to build mobile applications

## Support

If you encounter any issues:
1. Check the Laravel logs in `storage/logs/`
2. Verify all environment variables are set correctly
3. Ensure all dependencies are installed
4. Check database connection and permissions

Happy coding! 🎉
