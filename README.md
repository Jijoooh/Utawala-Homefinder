# Utawala Homefinder - Real Estate Platform

A complete Laravel-based real estate management system with M-Pesa integration for Kenyan property transactions.

## 🚀 Features

- **User Management**: Customer, Agent, and Admin roles with secure authentication
- **Property Listings**: Full CRUD operations for properties with image uploads
- **Advanced Search & Filtering**: Find properties by location, type, price range, etc.
- **M-Pesa Integration**: Secure payment processing for transactions (optional)
- **Admin Dashboard**: Comprehensive management tools and analytics
- **User Dashboard**: Personal property listings and transaction history
- **Responsive Design**: Mobile and desktop optimized interface

## 📋 Prerequisites

- PHP 8.1 or higher
- Composer
- MySQL 5.7+
- Node.js (optional, for frontend assets)

## 🛠️ Local Development Setup

### 1. Clone and Install Dependencies
```bash
git clone <your-repo-url>
cd utawala-homefinder
composer install
```

### 2. Environment Configuration
```bash
cp .env.example .env
php artisan key:generate
```

Configure your `.env` file with database credentials and other settings.

### 3. Database Setup
```bash
php artisan migrate
php artisan db:seed
php artisan storage:link
```

### 4. Start Development Server
```bash
php artisan serve
```

Visit `http://localhost:8000` to access the application.

## 🌐 Production Deployment to Render

### Step 1: Push Code to GitHub
```bash
git init
git add .
git commit -m "Initial commit - Utawala Homefinder ready for Render deployment"
git remote add origin https://github.com/yourusername/utawala-homefinder.git
git push -u origin main
```

### Step 2: Deploy on Render
1. Go to [Render Dashboard](https://dashboard.render.com)
2. Click "New" → "Blueprint"
3. Connect your GitHub repository
4. Render will automatically detect `render.yaml` and set up services

### Step 3: Configure Environment Variables

**Required Variables:**
```
APP_NAME=Utawala Homefinder
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-app-name.onrender.com
```

**Database (auto-configured by Render):**
```
DB_CONNECTION=mysql
# DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD will be auto-set
```

**M-Pesa Integration (Optional - for payment processing):**
```
MPESA_CONSUMER_KEY=your_safaricom_consumer_key
MPESA_CONSUMER_SECRET=your_safaricom_consumer_secret
MPESA_BUSINESS_SHORT_CODE=your_business_short_code
MPESA_PASS_KEY=your_m-pesa_passkey
MPESA_CALLBACK_URL=https://your-app-name.onrender.com/api/mpesa/callback
MPESA_INITIATOR_NAME=your_initiator_name
MPESA_SECURITY_CREDENTIAL=your_security_credential
```

**Note:** M-Pesa credentials are obtained from [Safaricom Developer Portal](https://developer.safaricom.co.ke/). The app works without them, but payment features will be disabled.

### Step 4: Deploy
- Click "Create Blueprint" in Render
- Render will build and deploy automatically
- Your app will be live at: `https://your-app-name.onrender.com`

## 📊 Default Test Accounts

After deployment, use these accounts for testing:

**Admin Account:**
- Email: `admin@utawala.com`
- Password: `password123`

**User Account:**
- Email: `user@example.com`
- Password: `password`

## 🏗️ Project Structure

```
utawala-homefinder/
├── app/
│   ├── Http/Controllers/
│   │   ├── PropertyController.php
│   │   ├── Auth/ (Login/Register)
│   │   ├── Admin/AdminController.php
│   │   └── Payment/MpesaController.php
│   ├── Models/
│   │   ├── User.php
│   │   ├── Property.php
│   │   └── MpesaTransaction.php
│   └── Services/MpesaService.php
├── database/
│   ├── migrations/
│   └── seeders/PropertySeeder.php
├── public/
│   ├── css/
│   └── js/
├── resources/views/
│   ├── auth/
│   ├── properties/
│   ├── user/
│   ├── admin/
│   └── layouts/
├── routes/
│   ├── web.php
│   └── api.php
├── config/services.php
├── render.yaml          # Render deployment config
├── Dockerfile           # Container configuration
└── deploy-render.sh     # Deployment script
```

## 💳 M-Pesa Integration

The application includes full M-Pesa API integration supporting:

- **STK Push**: Prompt users for payment via M-Pesa
- **B2C Payments**: Send money to customers
- **C2B Payments**: Receive payments from customers
- **Transaction Tracking**: Complete payment history

### Getting M-Pesa Credentials

1. Register at [Safaricom Developer Portal](https://developer.safaricom.co.ke/)
2. Create an app to get Consumer Key and Consumer Secret
3. Configure your business shortcode and passkey
4. Register callback URLs in your app settings

## 🔧 API Endpoints

### Authentication
- `POST /login` - User login
- `POST /register` - User registration
- `POST /logout` - User logout

### Properties
- `GET /properties` - List all properties
- `POST /properties` - Create property (Agent only)
- `GET /properties/{id}` - View property details
- `PUT /properties/{id}` - Update property
- `DELETE /properties/{id}` - Delete property

### Payments (M-Pesa)
- `POST /api/mpesa/initiate-payment` - Start STK Push
- `POST /api/mpesa/query-status` - Check payment status
- `POST /api/mpesa/callback` - Payment confirmation

## 🧪 Testing

### Local Testing
```bash
php artisan test
```

### Manual Testing Checklist
- [ ] User registration and login
- [ ] Property creation and listing
- [ ] Search and filtering
- [ ] Admin dashboard access
- [ ] File uploads
- [ ] Responsive design

## 🚀 Deployment Checklist

- [ ] Code pushed to GitHub
- [ ] Render blueprint created
- [ ] Environment variables configured
- [ ] Database migrations run
- [ ] Application accessible
- [ ] M-Pesa integration tested (if enabled)
- [ ] SSL certificate active
- [ ] Domain configured (optional)

## 📞 Support

For issues or questions:
- Check the documentation files in the project
- Review [Laravel Documentation](https://laravel.com/docs)
- Visit [Safaricom Developer Portal](https://developer.safaricom.co.ke/) for M-Pesa issues

## 📄 License

This project is licensed under the MIT License.

---

**Version:** 1.0.0
**Last Updated:** January 2025
**Status:** Production Ready 🚀
