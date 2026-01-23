# Utawala Homefinder - Local Development Setup Guide

This guide will help you set up the Utawala Homefinder Laravel application on your local Windows machine for development and testing.

## Prerequisites

### 1. Install PHP 8.1+
- Download PHP 8.1+ from: https://windows.php.net/download/
- Choose the "VC15 x64 Thread Safe" version (zip file)
- Extract to `C:\php`
- Add `C:\php` to your system PATH environment variable

### 2. Install Composer
- Download Composer from: https://getcomposer.org/download/
- Run the installer
- Verify installation: `composer --version`

### 3. Install MySQL/MariaDB
- Download MySQL from: https://dev.mysql.com/downloads/mysql/
- Or use XAMPP: https://www.apachefriends.org/download.html
- Create a database named `utawala_homefinder`

### 4. Install Git (Optional)
- Download from: https://git-scm.com/download/win

## Setup Steps

### Step 1: Verify Installations
```bash
# Check PHP version
php --version

# Check Composer version
composer --version

# Check if MySQL is running (if using XAMPP, start it)
```

### Step 2: Configure Environment
Create a `.env` file in the project root:

```env
APP_NAME=UtawalaHomefinder
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost:8000

LOG_CHANNEL=stack
LOG_DEPRECATIONS_CHANNEL=null
LOG_LEVEL=debug

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=utawala_homefinder
DB_USERNAME=your_mysql_username
DB_PASSWORD=your_mysql_password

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

# M-Pesa Configuration (for testing)
MPESA_CONSUMER_KEY=your_test_consumer_key
MPESA_CONSUMER_SECRET=your_test_consumer_secret
MPESA_BUSINESS_SHORT_CODE=your_test_shortcode
MPESA_PASS_KEY=your_test_passkey
MPESA_CALLBACK_URL=http://localhost:8000/api/mpesa/callback
MPESA_INITIATOR_NAME=your_initiator_name
MPESA_SECURITY_CREDENTIAL=your_security_credential
```

### Step 3: Run Deployment Script
```bash
# Run the deployment script
.\deploy.bat
```

### Step 4: Start Development Server
```bash
# Start Laravel development server
php artisan serve
```

The application will be available at: http://localhost:8000

## Default Test Accounts

After running the deployment script, you can log in with:

**Admin Account:**
- Email: admin@utawala.com
- Password: password123

**Sample User Account:**
- Email: user@example.com
- Password: password

## Testing Features

### 1. User Registration & Authentication
- Register as Customer or Agent
- Login/logout functionality
- Role-based access control

### 2. Property Management
- Browse properties (only those with paid advertising)
- View property details
- Pay for location access (10 Ksh)
- Create properties (Agent role)
- Pay for advertising (50/100 Ksh)

### 3. M-Pesa Integration
- Test payments with M-Pesa sandbox
- Transaction history tracking
- Callback processing

### 4. Admin Features
- User management
- Property oversight
- Transaction monitoring
- Fee management

## Troubleshooting

### PHP Not Recognized
- Ensure PHP is added to PATH
- Restart command prompt/PowerShell
- Check `php --version`

### Composer Not Found
- Reinstall Composer
- Check PATH environment variable

### Database Connection Error
- Ensure MySQL is running
- Verify database credentials in `.env`
- Create database: `utawala_homefinder`

### Permission Errors
- Run command prompt as Administrator
- Check folder permissions

### Port 8000 Already in Use
- Change port: `php artisan serve --port=8080`
- Kill process using port 8000

## Development Commands

```bash
# Clear all caches
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Run migrations
php artisan migrate

# Seed database
php artisan db:seed

# Create storage link
php artisan storage:link

# Generate application key
php artisan key:generate
```

## Next Steps

1. Test all user flows
2. Configure M-Pesa sandbox credentials
3. Test payment integrations
4. Customize styling if needed
5. Add additional features

## Production Deployment

When ready for production:
1. Choose a hosting provider (DigitalOcean, AWS, etc.)
2. Upload files to server
3. Run `./deploy.sh` on server
4. Configure production `.env`
5. Set up domain and SSL

For detailed production deployment, see `LAUNCH_GUIDE.md`
