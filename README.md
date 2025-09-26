# 💰 Expense & Budget Tracker

A comprehensive Laravel-based expense and budget tracking application with multi-user roles, JWT authentication, and advanced reporting features.

## 🚀 Features

### Core Features
- **JWT Authentication** - Secure token-based authentication
- **Role-based Access Control** - Admin and User roles with different permissions
- **Expense Management** - Add, edit, delete, and categorize expenses
- **Budget Tracking** - Set and monitor budgets by category
- **Advanced Reporting** - Monthly/yearly reports with charts
- **Export Functionality** - CSV, PDF, and Excel export options

### Admin Features
- **User Management** - View, edit, activate/deactivate users
- **Analytics Dashboard** - Top spenders, expense statistics
- **Bulk Export** - Export all user data and reports
- **Category Management** - Create and manage expense categories

### Technical Features
- **RESTful API** - Complete API for mobile integration
- **AJAX Support** - Dynamic updates without page reload
- **Laravel Excel Integration** - Advanced Excel import/export
- **PDF Generation** - Professional report generation
- **Jobs & Queues** - Background processing capabilities

## 🛠️ Installation & Setup

### Prerequisites
- PHP 8.1 or higher
- Composer
- MySQL 5.7 or higher
- Laravel CLI (optional)

### Step 1: Clone/Download the Project
```bash
# If you have the project files, navigate to the project directory
cd expense-tracker
```

### Step 2: Install Dependencies
```bash
composer install
```

### Step 3: Environment Configuration
1. Copy `.env.example` to `.env`:
```bash
cp .env.example .env
```

2. Update the `.env` file with your database credentials:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=expense_tracker
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

3. Generate application key:
```bash
php artisan key:generate
```

4. Generate JWT secret:
```bash
php artisan jwt:secret
```

### Step 4: Database Setup
1. Create the database:
```sql
CREATE DATABASE expense_tracker;
```

2. Run migrations:
```bash
php artisan migrate
```

3. Seed the database with sample data:
```bash
php artisan db:seed
```

### Step 5: Start the Application
```bash
php artisan serve
```

The application will be available at `http://localhost:8000`

## 🔑 Default Credentials

### Admin User
- **Email:** admin@expensetracker.com
- **Password:** password
- **Role:** Admin

### Sample Users
- **Email:** john@example.com
- **Password:** password
- **Role:** User

- **Email:** jane@example.com
- **Password:** password
- **Role:** User

## 📡 API Endpoints

### Authentication
- `POST /api/register` - User registration
- `POST /api/login` - User login
- `POST /api/logout` - User logout
- `POST /api/refresh` - Refresh token
- `GET /api/user-profile` - Get user profile

### Expenses
- `GET /api/expenses` - List user expenses
- `POST /api/expenses` - Create expense
- `GET /api/expenses/{id}` - Get expense details
- `PUT /api/expenses/{id}` - Update expense
- `DELETE /api/expenses/{id}` - Delete expense
- `GET /api/expenses-statistics` - Get expense statistics

### Categories
- `GET /api/categories` - List categories
- `GET /api/categories/{id}` - Get category details
- `POST /api/categories` - Create category (Admin only)
- `PUT /api/categories/{id}` - Update category (Admin only)
- `DELETE /api/categories/{id}` - Delete category (Admin only)

### Exports
- `GET /api/export/expenses/csv` - Export expenses to CSV
- `GET /api/export/expenses/pdf` - Export expenses to PDF
- `GET /api/export/expenses/excel` - Export expenses to Excel

### Admin Routes
- `GET /api/admin/users` - List all users
- `PUT /api/admin/users/{id}/status` - Update user status
- `PUT /api/admin/users/{id}/role` - Update user role
- `GET /api/admin/expenses` - List all expenses
- `GET /api/admin/top-spenders` - Get top spenders
- `GET /api/admin/dashboard-stats` - Get dashboard statistics
- `GET /api/admin/export/users/csv` - Export users to CSV

## 🔧 Configuration

### JWT Configuration
The JWT configuration is located in `config/jwt.php`. Key settings:
- `JWT_TTL` - Token time to live (default: 60 minutes)
- `JWT_REFRESH_TTL` - Refresh token TTL (default: 2 weeks)
- `JWT_ALGO` - Hashing algorithm (default: HS256)

### Database Configuration
Update `config/database.php` for your database settings.

## 📊 Database Schema

### Users Table
- `id` - Primary key
- `name` - User's full name
- `email` - Unique email address
- `password` - Hashed password
- `role` - 'user' or 'admin'
- `is_active` - Boolean status
- `email_verified_at` - Email verification timestamp
- `created_at`, `updated_at` - Timestamps

### Expense Categories Table
- `id` - Primary key
- `name` - Category name
- `description` - Category description
- `color` - Hex color code
- `created_at`, `updated_at` - Timestamps

### Expenses Table
- `id` - Primary key
- `user_id` - Foreign key to users
- `category_id` - Foreign key to categories
- `amount` - Expense amount (decimal)
- `expense_date` - Date of expense
- `description` - Expense description
- `created_at`, `updated_at` - Timestamps

### Budgets Table
- `id` - Primary key
- `user_id` - Foreign key to users
- `category_id` - Foreign key to categories
- `amount` - Budget amount (decimal)
- `start_date` - Budget start date
- `end_date` - Budget end date
- `created_at`, `updated_at` - Timestamps

## 🧪 Testing the API

### Using Postman or Similar Tools

1. **Register a new user:**
```json
POST /api/register
{
    "name": "Test User",
    "email": "test@example.com",
    "password": "password",
    "password_confirmation": "password"
}
```

2. **Login:**
```json
POST /api/login
{
    "email": "test@example.com",
    "password": "password"
}
```

3. **Use the token in subsequent requests:**
```
Authorization: Bearer YOUR_JWT_TOKEN
```

### Using cURL

```bash
# Login
curl -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@expensetracker.com","password":"password"}'

# Get expenses (replace TOKEN with actual token)
curl -X GET http://localhost:8000/api/expenses \
  -H "Authorization: Bearer TOKEN"
```

## 🚀 Deployment

### Production Setup
1. Set `APP_ENV=production` in `.env`
2. Set `APP_DEBUG=false` in `.env`
3. Configure your production database
4. Run `php artisan config:cache`
5. Run `php artisan route:cache`
6. Run `php artisan view:cache`

### Server Requirements
- PHP 8.1+
- MySQL 5.7+
- Composer
- Web server (Apache/Nginx)

## 📝 License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## 🤝 Contributing

1. Fork the project
2. Create your feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

## 📞 Support

For support, email support@expensetracker.com or create an issue in the repository.

---

**Built with ❤️ using Laravel & JWT Authentication**
