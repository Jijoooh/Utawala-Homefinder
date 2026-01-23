# ⚡ Quick Start Guide - 5 Minutes to Launch

## What You Just Got

A complete, production-ready Laravel real estate platform with:
- Full authentication system (3 user roles)
- Property listing and management
- M-Pesa payment integration
- Admin dashboard
- User dashboards

## 🚀 Get Running in 5 Steps

### Step 1: Configure Database (1 min)
```bash
# Copy the environment file
cp .env.example .env

# Edit .env and update these lines:
# DB_DATABASE=utawala_homefinder
# DB_USERNAME=your_db_user
# DB_PASSWORD=your_db_password
```

### Step 2: Install Dependencies (1 min)
```bash
# If you haven't already, install PHP dependencies
composer install
```

### Step 3: Setup Application (1 min)
```bash
# Generate application key
php artisan key:generate

# Create database tables
php artisan migrate

# Add sample data
php artisan db:seed

# Create storage link for file uploads
php artisan storage:link
```

### Step 4: Start Server (1 min)
```bash
# Start the development server
php artisan serve

# App is now at: http://localhost:8000
```

### Step 5: Login and Explore (1 min)
Open browser to `http://localhost:8000`

**Test Account:**
- Email: `admin@utawala.com`
- Password: `password123`

---

## 🎯 Key URLs

After starting the server:

| Page | URL | Access |
|------|-----|--------|
| Home | http://localhost:8000 | Everyone |
| Properties | http://localhost:8000/properties | Everyone |
| Login | http://localhost:8000/login | Guests |
| Register | http://localhost:8000/register | Guests |
| Dashboard | http://localhost:8000/dashboard | Logged In |
| Admin | http://localhost:8000/admin/dashboard | Admin Only |

---

## 👥 User Roles

Three different user types are available:

### Admin
- Email: admin@utawala.com
- Password: password123
- Access: Everything + Admin Dashboard
- Can: Manage users, properties, view all transactions

### Agent (Real Estate Agent)
- Register with "Real Estate Agent" option
- Access: Dashboard, list properties, view listings
- Can: Create/edit/delete own properties

### Customer
- Register with "Customer" option
- Access: Browse properties, view details, contact agents
- Can: View property listings, make payments

---

## 🔧 Customization

### Change Default Admin Password
```bash
php artisan tinker
# Then run: User::find(1)->update(['password' => Hash::make('newpassword')])
exit
```

### Add More Test Users
Edit `database/seeders/DatabaseSeeder.php` and change the factory counts, then:
```bash
php artisan db:seed
```

### Update Site Name/Title
Edit `.env` and change:
```
APP_NAME=UtawalaH
```

---

## 💰 M-Pesa Setup

To enable payments:

1. Register at https://developer.safaricom.co.ke/
2. Create an app and get credentials
3. Update `.env` with:
   ```
   MPESA_CONSUMER_KEY=your_key
   MPESA_CONSUMER_SECRET=your_secret
   MPESA_BUSINESS_SHORT_CODE=your_shortcode
   MPESA_PASS_KEY=your_passkey
   MPESA_CALLBACK_URL=http://yourdomain.com/api/mpesa/callback
   ```

---

## 📱 Test Features

### 1. Authentication
- ✅ Register new account
- ✅ Login with email
- ✅ Logout

### 2. Properties
- ✅ Browse properties
- ✅ Search/filter properties
- ✅ View property details
- ✅ List new property (Agent only)

### 3. User Dashboard
- ✅ View your listings
- ✅ View transaction history
- ✅ View profile

### 4. Admin Dashboard
- ✅ View system statistics
- ✅ Manage users
- ✅ Manage properties
- ✅ View all transactions

---

## 🆘 Troubleshooting

### Port 8000 already in use?
```bash
# Use different port
php artisan serve --port=8001
```

### Database connection error?
1. Check credentials in `.env`
2. Verify MySQL is running
3. Ensure database exists: `utawala_homefinder`

### Migration errors?
```bash
# Rollback and retry
php artisan migrate:reset
php artisan migrate
php artisan db:seed
```

### Files not found (404)?
```bash
# Clear routes cache
php artisan route:clear
```

---

## 📚 Next Steps

1. **Customize** the application to your needs
2. **Add** your own properties
3. **Configure** M-Pesa for real payments
4. **Deploy** to a production server
5. **Promote** to your customers

---

## 🔗 Important Files

- `routes/web.php` - All website routes
- `routes/api.php` - API endpoints
- `.env` - Configuration
- `database/seeders/` - Sample data
- `resources/views/` - HTML templates
- `app/Models/` - Database models
- `app/Http/Controllers/` - Business logic

---

## 📖 Documentation

For detailed information, see:
- `LAUNCH_GUIDE.md` - Complete deployment guide
- `MPESA_INTEGRATION.md` - Payment integration
- `IMPLEMENTATION_SUMMARY.md` - Feature overview

---

## ✅ You're Ready!

Your Utawala Homefinder application is **fully functional and ready to customize**.

Happy coding! 🎉

For support, visit the documentation files or review the code comments.
