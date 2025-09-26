<?php
/**
 * Expense Tracker Setup Script
 * 
 * This script helps set up the Expense Tracker application
 * Run this script after installing dependencies with: php setup.php
 */

echo "🚀 Expense Tracker Setup Script\n";
echo "================================\n\n";

// Check if we're in the right directory
if (!file_exists('composer.json')) {
    echo "❌ Error: composer.json not found. Please run this script from the project root directory.\n";
    exit(1);
}

// Check if .env file exists
if (!file_exists('.env')) {
    echo "📝 Creating .env file from .env.example...\n";
    if (file_exists('.env.example')) {
        copy('.env.example', '.env');
        echo "✅ .env file created successfully!\n";
    } else {
        echo "❌ Error: .env.example not found. Please create .env file manually.\n";
        exit(1);
    }
} else {
    echo "✅ .env file already exists.\n";
}

// Generate application key
echo "🔑 Generating application key...\n";
$envContent = file_get_contents('.env');
if (strpos($envContent, 'APP_KEY=') !== false && strpos($envContent, 'APP_KEY=base64:') === false) {
    $key = 'base64:' . base64_encode(random_bytes(32));
    $envContent = preg_replace('/APP_KEY=.*/', 'APP_KEY=' . $key, $envContent);
    file_put_contents('.env', $envContent);
    echo "✅ Application key generated!\n";
} else {
    echo "✅ Application key already exists.\n";
}

// Generate JWT secret
echo "🔐 Generating JWT secret...\n";
$envContent = file_get_contents('.env');
if (strpos($envContent, 'JWT_SECRET=') !== false && strpos($envContent, 'JWT_SECRET=base64:') === false) {
    $jwtSecret = base64_encode(random_bytes(64));
    $envContent = preg_replace('/JWT_SECRET=.*/', 'JWT_SECRET=' . $jwtSecret, $envContent);
    file_put_contents('.env', $envContent);
    echo "✅ JWT secret generated!\n";
} else {
    echo "✅ JWT secret already exists.\n";
}

echo "\n📋 Next Steps:\n";
echo "==============\n";
echo "1. Update your database credentials in .env file:\n";
echo "   DB_DATABASE=expense_tracker\n";
echo "   DB_USERNAME=your_username\n";
echo "   DB_PASSWORD=your_password\n\n";

echo "2. Create the database in MySQL:\n";
echo "   CREATE DATABASE expense_tracker;\n\n";

echo "3. Run the migrations:\n";
echo "   php artisan migrate\n\n";

echo "4. Seed the database with sample data:\n";
echo "   php artisan db:seed\n\n";

echo "5. Start the development server:\n";
echo "   php artisan serve\n\n";

echo "6. Visit http://localhost:8000 in your browser\n\n";

echo "🔑 Default Login Credentials:\n";
echo "============================\n";
echo "Admin: admin@expensetracker.com / password\n";
echo "User:  john@example.com / password\n\n";

echo "📡 API Documentation:\n";
echo "=====================\n";
echo "All API endpoints are available at /api/\n";
echo "Use JWT tokens for authentication\n";
echo "Example: POST /api/login\n";
echo "         GET /api/expenses (with Bearer token)\n\n";

echo "✅ Setup script completed successfully!\n";
echo "Happy coding! 🎉\n";
