# Utawala Homefinder - Launch Guide

A complete Laravel-based real estate platform with M-Pesa integration for Kenyan property transactions.

## Project Overview

Utawala Homefinder is a full-featured real estate management system that includes:

- **User Management**: Customer, Agent, and Admin roles
- **Property Listings**: Full CRUD operations for properties
- **Advanced Search & Filtering**: Find properties by location, type, price range, etc.
- **M-Pesa Integration**: Secure payment processing for transactions
- **Admin Dashboard**: Comprehensive management tools
- **User Dashboard**: Personal property listings and transaction history
- **Authentication**: Secure login and registration system

## Pre-Launch Checklist

### 1. System Requirements
- PHP 8.1 or higher
- MySQL 5.7+
- Composer
- Node.js (optional, for frontend build tools)

### 2. Installation Steps

```bash
# Clone or extract the project
cd Utawala\ H

# Install PHP dependencies
composer install

# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate

# Create database
# Create new MySQL database: utawala_homefinder

# Configure .env file with your database credentials
# Update: DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD

# Run migrations
php artisan migrate

# Seed database with sample data
php artisan db:seed

# Create storage link for file uploads
php artisan storage:link

# Clear caches
php artisan cache:clear
php artisan config:clear
php artisan route:clear
```

### 3. M-Pesa Configuration

Update your `.env` file with M-Pesa credentials:

```env
MPESA_CONSUMER_KEY=your_safaricom_consumer_key
MPESA_CONSUMER_SECRET=your_safaricom_consumer_secret
MPESA_BUSINESS_SHORT_CODE=your_business_short_code
MPESA_PASS_KEY=your_m-pesa_passkey
MPESA_CALLBACK_URL=https://yourdomain.com/api/mpesa/callback
MPESA_INITIATOR_NAME=your_initiator_name
MPESA_SECURITY_CREDENTIAL=your_security_credential
```

Get credentials from: https://developer.safaricom.co.ke/

### 4. Start Development Server

```bash
# Option 1: Using PHP built-in server
php artisan serve

# The application will be available at: http://localhost:8000
```

### 5. Default Test Accounts

After seeding:

**Admin Account:**
- Email: admin@utawala.com
- Password: password123

**Access Levels:**
- Admin: Full access to all features and admin dashboard
- Agent: Can list properties and manage listings
- Customer: Can browse properties and make payments

## Project Structure

```
project-root/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── PropertyController.php
│   │   │   ├── Auth/ (LoginController, RegisterController)
│   │   │   ├── Admin/AdminController.php
│   │   │   ├── User/DashboardController.php
│   │   │   └── Payment/MpesaController.php
│   │   └── Middleware/
│   ├── Models/
│   │   ├── User.php
│   │   ├── Property.php
│   │   └── MpesaTransaction.php
│   ├── Services/
│   │   └── MpesaService.php
│   ├── Facades/
│   │   └── Mpesa.php
│   └── Providers/
│       └── MpesaServiceProvider.php
├── database/
│   ├── migrations/
│   └── seeders/
├── routes/
│   ├── web.php
│   └── api.php
├── resources/
│   └── views/
│       ├── auth/
│       ├── properties/
│       ├── user/
│       ├── admin/
│       └── layouts/
├── public/
│   ├── css/
│   └── js/
└── config/
    └── services.php
```

## Key Features

### Authentication
- User registration (Customer/Agent roles)
- Secure login with session management
- Logout functionality
- Role-based access control

### Property Management
- Create, read, update, delete property listings
- Image upload and gallery
- Advanced filtering (location, type, price range, bedrooms)
- Featured properties display
- Property search functionality

### User Roles

**Customer:**
- Browse all properties
- View property details
- Contact agents
- Make payments for bookings/deposits
- View transaction history

**Agent:**
- All customer features
- List new properties
- Manage own property listings
- View dashboard with property stats
- Access to M-Pesa transaction history

**Admin:**
- Manage all users
- Manage all properties
- View all transactions
- Generate reports
- System configuration

### M-Pesa Integration
- STK Push (Lipa Na M-Pesa Online)
- B2C Payments (Business to Customer)
- C2B Payments (Customer to Business)
- Transaction tracking and history
- Callback handling for payment confirmations

### Admin Dashboard
- User statistics
- Property count
- Total revenue
- Recent transactions
- User management
- Property management
- Transaction management

## API Endpoints

### Authentication
- `POST /login` - User login
- `POST /register` - User registration
- `POST /logout` - User logout

### Properties
- `GET /properties` - List all available properties
- `GET /properties/{id}` - Get property details
- `POST /properties` - Create new property (Agent only)
- `PUT /properties/{id}` - Update property
- `DELETE /properties/{id}` - Delete property
- `GET /properties/search` - Search properties

### User
- `GET /dashboard` - User dashboard
- `GET /profile` - User profile
- `POST /profile` - Update profile

### Admin
- `GET /admin/dashboard` - Admin dashboard
- `GET /admin/users` - Manage users
- `GET /admin/properties` - Manage properties
- `GET /admin/transactions` - View transactions

### M-Pesa Payments
- `POST /api/mpesa/initiate-payment` - Initiate STK Push
- `POST /api/mpesa/query-status` - Check payment status
- `POST /api/mpesa/b2c-payment` - Send B2C payment
- `POST /api/mpesa/callback` - Payment callback

## Database Schema

### Users Table
- id, name, email, phone, role, password, email_verified_at, remember_token, timestamps

### Properties Table
- id, user_id, title, description, property_type, location, price, bedrooms, bathrooms, square_feet, amenities, featured_image, images, is_featured, status, soft_deletes, timestamps

### M-Pesa Transactions Table
- id, user_id, phone_number, amount, checkout_request_id, merchant_request_id, result_code, result_description, transaction_id, transaction_date, account_reference, transaction_description, status, callback_data, timestamps

## Security Considerations

1. **Environment Variables**: All sensitive data stored in `.env`
2. **Authentication**: Laravel Sanctum for API security
3. **CSRF Protection**: Enabled on all forms
4. **SQL Injection**: Protected via Eloquent ORM
5. **Password Hashing**: Using bcrypt
6. **HTTPS**: Required for production
7. **Rate Limiting**: Can be implemented on payment endpoints
8. **Input Validation**: Server-side validation on all inputs

## Performance Optimization

1. Use database indexes on frequently queried columns
2. Implement caching for property listings
3. Optimize images before upload
4. Use CDN for static assets in production
5. Implement pagination for large datasets

## Deployment Instructions

### Using Shared Hosting (cPanel/Plesk)
1. Upload files to `public_html` folder
2. Create MySQL database via cPanel
3. Upload and configure `.env` file
4. Run migrations: `php artisan migrate --force`
5. Set proper file permissions (755 for directories, 644 for files)

### Using VPS/Dedicated Server
1. Install PHP 8.1+, MySQL, Composer
2. Clone repository from Git
3. Run: `composer install --optimize-autoloader --no-dev`
4. Configure `.env` with production values
5. Generate new APP_KEY
6. Set `APP_ENV=production` and `APP_DEBUG=false`
7. Run: `php artisan migrate --force`
8. Configure web server (Nginx/Apache)
9. Set up SSL certificate
10. Configure cron job for queues (if needed)

### Using Platform as a Service (Heroku, Render, etc.)
Follow platform-specific deployment guidelines with above steps integrated.

## Troubleshooting

### 404 on routes
- Clear routes cache: `php artisan route:clear`
- Check `.htaccess` file in public folder
- Verify web server rewrite rules

### Database connection errors
- Verify credentials in `.env`
- Check MySQL is running
- Confirm database exists
- Check database user permissions

### M-Pesa payment failures
- Verify credentials in `.env`
- Check callback URL is publicly accessible
- Test with Safaricom sandbox first
- Check firewall/WAF rules
- Verify phone number format (254XXXXXXXXX)

### File upload issues
- Check `storage/app/uploads` permissions (777)
- Verify `storage` link created: `php artisan storage:link`
- Check max upload size in php.ini

## Support & Documentation

- [Laravel Documentation](https://laravel.com/docs)
- [Safaricom M-Pesa API](https://developer.safaricom.co.ke/)
- [MPESA_INTEGRATION.md](./MPESA_INTEGRATION.md) - Detailed M-Pesa guide

## License

This project is licensed under the MIT License.

## Support Contact

For issues or questions:
- Email: support@utawala.com
- Phone: +254 712 345 678
- Website: https://utawala.com

---

**Last Updated**: January 15, 2026
**Version**: 1.0.0 - Ready for Launch
