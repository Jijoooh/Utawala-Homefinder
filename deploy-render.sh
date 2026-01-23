#!/bin/bash

# Utawala Homefinder - Render Deployment Script
# This script prepares the application for Render deployment

echo "🚀 Preparing Utawala Homefinder for Render deployment..."

# Check if we're in the project directory
if [ ! -f "composer.json" ]; then
    echo "❌ Error: composer.json not found. Please run this script from the project root directory."
    exit 1
fi

# Check if render.yaml exists
if [ ! -f "render.yaml" ]; then
    echo "❌ Error: render.yaml not found. Please ensure render.yaml is present."
    exit 1
fi

# Check if Dockerfile exists
if [ ! -f "Dockerfile" ]; then
    echo "❌ Error: Dockerfile not found. Please ensure Dockerfile is present."
    exit 1
fi

echo "📦 Installing production dependencies..."
composer install --optimize-autoloader --no-dev --no-interaction

echo "🔑 Generating application key..."
php artisan key:generate

echo "🗄️ Running database migrations..."
php artisan migrate --force

echo "🌱 Seeding database with sample data..."
php artisan db:seed --force

echo "🔗 Creating storage link..."
php artisan storage:link

echo "🧹 Optimizing application..."
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo "✅ Application prepared for Render deployment!"
echo ""
echo "📋 Next steps:"
echo "1. Push your code to GitHub"
echo "2. Connect your repository to Render"
echo "3. Render will automatically deploy using render.yaml"
echo "4. Configure environment variables in Render dashboard"
echo "5. Set up M-Pesa credentials for production"
echo ""
echo "🔗 Render Dashboard: https://dashboard.render.com"
echo "📖 Deployment Guide: https://docs.render.com/deploy-laravel"
