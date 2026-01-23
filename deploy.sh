#!/bin/bash

# Utawala Homefinder Deployment Script
# This script sets up the Laravel application for production deployment

echo "🚀 Starting Utawala Homefinder Deployment..."

# Check if we're in the project directory
if [ ! -f "composer.json" ]; then
    echo "❌ Error: composer.json not found. Please run this script from the project root directory."
    exit 1
fi

# Check if PHP is installed
if ! command -v php &> /dev/null; then
    echo "❌ Error: PHP is not installed. Please install PHP 8.1 or higher."
    exit 1
fi

# Check if Composer is installed
if ! command -v composer &> /dev/null; then
    echo "❌ Error: Composer is not installed. Please install Composer."
    exit 1
fi

echo "📦 Installing PHP dependencies..."
composer install --optimize-autoloader --no-dev --no-interaction

echo "🔑 Generating application key..."
php artisan key:generate

echo "📝 Copying environment file..."
if [ ! -f ".env" ]; then
    cp .env.example .env
    echo "⚠️  Please configure your .env file with database credentials and M-Pesa settings."
    echo "   Edit .env file and run this script again."
    exit 1
fi

echo "🗄️  Running database migrations..."
php artisan migrate --force

echo "🌱 Seeding database with sample data..."
php artisan db:seed --force

echo "🔗 Creating storage link..."
php artisan storage:link

echo "🧹 Clearing caches..."
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

echo "📊 Setting proper permissions..."
chmod -R 755 storage/
chmod -R 755 bootstrap/cache/
chmod 644 .env

echo "✅ Deployment completed successfully!"
echo ""
echo "🌐 To start the application:"
echo "   php artisan serve"
echo ""
echo "📋 Next steps:"
echo "   1. Configure your .env file with production settings"
echo "   2. Set up your web server (Apache/Nginx)"
echo "   3. Configure SSL certificate"
echo "   4. Set up domain and DNS"
echo "   5. Test M-Pesa integration"
echo ""
echo "📖 For detailed instructions, see LAUNCH_GUIDE.md"
