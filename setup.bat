@echo off
echo Setting up Expense Tracker Application...
echo ========================================

echo.
echo Step 1: Installing dependencies...
C:\xampp\php\php.exe C:\xampp\composer\composer.phar install

echo.
echo Step 2: Creating .env file...
if not exist .env (
    copy .env.example .env
    echo .env file created!
) else (
    echo .env file already exists!
)

echo.
echo Step 3: Generating application key...
C:\xampp\php\php.exe artisan key:generate

echo.
echo Step 4: Generating JWT secret...
C:\xampp\php\php.exe artisan jwt:secret

echo.
echo Step 5: Running database migrations...
C:\xampp\php\php.exe artisan migrate

echo.
echo Step 6: Seeding database...
C:\xampp\php\php.exe artisan db:seed

echo.
echo Step 7: Starting the application...
echo ========================================
echo Application will be available at: http://localhost:8000
echo Login credentials:
echo Admin: admin@expensetracker.com / password
echo User: john@example.com / password
echo ========================================
echo.

C:\xampp\php\php.exe artisan serve

pause
