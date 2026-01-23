@echo off
REM Utawala Homefinder Deployment Script for Windows
REM This script sets up the Laravel application for production deployment

echo 🚀 Starting Utawala Homefinder Deployment...

REM Check if we're in the project directory
if not exist "composer.json" (
    echo ❌ Error: composer.json not found. Please run this script from the project root directory.
    pause
    exit /b 1
)

REM Check if PHP is installed
php --version >nul 2>&1
if errorlevel 1 (
    echo ❌ Error: PHP is not installed. Please install PHP 8.1 or higher.
    pause
    exit /b 1
)

REM Check if Composer is installed
composer --version >nul 2>&1
if errorlevel 1 (
    echo ❌ Error: Composer is not installed. Please install Composer.
    pause
    exit /b 1
)

echo 📦 Installing PHP dependencies...
composer install --optimize-autoloader --no-dev --no-interaction

echo 🔑 Generating application key...
php artisan key:generate

echo 📝 Checking environment file...
if not exist ".env" (
    copy .env.example .env
    echo ⚠️  Please configure your .env file with database credentials and M-Pesa settings.
    echo    Edit .env file and run this script again.
    pause
    exit /b 1
)

echo 🗄️  Running database migrations...
php artisan migrate --force

echo 🌱 Seeding database with sample data...
php artisan db:seed --force

echo 🔗 Creating storage link...
php artisan storage:link

echo 🧹 Clearing caches...
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

echo ✅ Deployment completed successfully!
echo.
echo 🌐 To start the application:
echo    php artisan serve
echo.
echo 📋 Next steps:
echo    1. Configure your .env file with production settings
echo    2. Set up your web server (Apache/IIS)
echo    3. Configure SSL certificate
echo    4. Set up domain and DNS
echo    5. Test M-Pesa integration
echo.
echo 📖 For detailed instructions, see LAUNCH_GUIDE.md

pause
