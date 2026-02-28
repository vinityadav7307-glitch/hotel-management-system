# 🏨 LuxeStay Hotel Management System
## Complete Setup Guide — Laravel + MySQL + Postman

---

## 📁 Project Structure

```
hotel-management/
├── app/
│   ├── Http/Controllers/
│   │   ├── DashboardController.php   # Dashboard stats
│   │   ├── RoomController.php        # Room CRUD
│   │   ├── BookingController.php     # Booking CRUD
│   │   ├── GuestController.php       # Guest CRUD
│   │   └── ApiController.php         # REST API for Postman
│   └── Models/
│       ├── Room.php
│       ├── Guest.php
│       └── Booking.php
├── database/
│   ├── migrations/                   # MySQL table definitions
│   └── seeders/DatabaseSeeder.php    # Sample data
├── resources/views/
│   ├── layouts/app.blade.php         # Main layout (sidebar + navbar)
│   ├── dashboard/index.blade.php     # Dashboard page
│   ├── rooms/                        # Room pages
│   ├── bookings/                     # Booking pages
│   └── guests/                       # Guest pages
├── routes/
│   ├── web.php                       # Web routes
│   └── api.php                       # API routes (Postman)
├── public/
│   ├── css/app.css                   # White theme styles
│   └── js/app.js
└── docs/
    └── HotelManagement.postman_collection.json
```

---

## ⚡ STEP 1 — Install PHP & Composer

### Windows
1. Download & install **XAMPP** → https://www.apachefriends.org
2. Download & install **Composer** → https://getcomposer.org/Composer-Setup.exe
3. Restart terminal after install

### macOS
```bash
brew install php
brew install composer
```

### Linux (Ubuntu)
```bash
sudo apt update
sudo apt install php8.2 php8.2-mbstring php8.2-xml php8.2-curl php8.2-mysql php8.2-zip
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer
```

**Verify:**
```bash
php --version    # Should be 8.1+
composer --version
```

---

## ⚡ STEP 2 — Create Laravel Project

```bash
# Create new Laravel project
composer create-project laravel/laravel hotel-management

# Go into the project
cd hotel-management
```

---

## ⚡ STEP 3 — Copy Project Files

Copy all files from this package into your `hotel-management` folder:

| From this package | Copy to Laravel project |
|-------------------|------------------------|
| `app/` | `app/` (merge) |
| `resources/views/` | `resources/views/` (merge) |
| `database/` | `database/` (merge) |
| `routes/web.php` | `routes/web.php` (replace) |
| `routes/api.php` | `routes/api.php` (replace) |
| `public/css/app.css` | `public/css/app.css` |
| `public/js/app.js` | `public/js/app.js` |
| `docs/` | `docs/` |

---

## ⚡ STEP 4 — Setup MySQL Database

### Option A: Using XAMPP (Recommended for beginners)
1. Open **XAMPP Control Panel**
2. Start **Apache** and **MySQL**
3. Open browser → go to `http://localhost/phpmyadmin`
4. Click **"New"** (left sidebar)
5. Database name: `hotel_management`
6. Collation: `utf8mb4_unicode_ci`
7. Click **Create**

### Option B: Using MySQL CLI
```bash
mysql -u root -p
# Enter your MySQL password

CREATE DATABASE hotel_management CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
EXIT;
```

---

## ⚡ STEP 5 — Configure .env File

Open `.env` in your project root and update:

```env
APP_NAME="LuxeStay Hotel"
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=hotel_management
DB_USERNAME=root
DB_PASSWORD=           # Leave empty if no password (XAMPP default)
                       # Or enter your MySQL password
```

---

## ⚡ STEP 6 — Run Migrations & Seed Database

```bash
# Create all tables in MySQL
php artisan migrate

# (Optional) Fill with sample data
php artisan db:seed

# Or do both at once
php artisan migrate --seed
```

After this you'll have:
- ✅ `rooms` table with 7 sample rooms
- ✅ `guests` table with 4 sample guests
- ✅ `bookings` table with 3 sample bookings

---

## ⚡ STEP 7 — Create Migration Files

You need 3 separate migration files. Create them:

```bash
php artisan make:migration create_rooms_table
php artisan make:migration create_guests_table
php artisan make:migration create_bookings_table
```

Then copy the migration code from `database/migrations/all_migrations.php` into each file.

### Rooms migration content:
```php
Schema::create('rooms', function (Blueprint $table) {
    $table->id();
    $table->string('room_number', 10)->unique();
    $table->integer('floor');
    $table->enum('type', ['standard', 'deluxe', 'suite', 'penthouse']);
    $table->integer('capacity');
    $table->decimal('price_per_night', 10, 2);
    $table->enum('status', ['available', 'occupied', 'maintenance'])->default('available');
    $table->text('amenities')->nullable();
    $table->text('description')->nullable();
    $table->timestamps();
});
```

### Guests migration content:
```php
Schema::create('guests', function (Blueprint $table) {
    $table->id();
    $table->string('first_name', 100);
    $table->string('last_name', 100);
    $table->string('email')->unique();
    $table->string('phone', 20)->nullable();
    $table->string('id_number', 50)->nullable();
    $table->string('nationality', 100)->nullable();
    $table->text('address')->nullable();
    $table->date('date_of_birth')->nullable();
    $table->timestamps();
});
```

### Bookings migration content:
```php
Schema::create('bookings', function (Blueprint $table) {
    $table->id();
    $table->foreignId('guest_id')->constrained()->onDelete('cascade');
    $table->foreignId('room_id')->constrained()->onDelete('cascade');
    $table->date('check_in');
    $table->date('check_out');
    $table->decimal('total_amount', 10, 2)->default(0);
    $table->enum('status', ['confirmed', 'checked_in', 'checked_out', 'cancelled'])->default('confirmed');
    $table->integer('adults')->default(1);
    $table->integer('children')->default(0);
    $table->text('special_requests')->nullable();
    $table->enum('payment_status', ['pending', 'paid', 'refunded'])->default('pending');
    $table->timestamps();
});
```

---

## ⚡ STEP 8 — Start the Development Server

```bash
php artisan serve
```

🎉 Open your browser: **http://localhost:8000**

You should see the hotel dashboard!

---

## ⚡ STEP 9 — Setup Postman

### Install Postman
Download from: https://www.postman.com/downloads/

### Import the Collection
1. Open Postman
2. Click **"Import"** (top left)
3. Choose **"File"**
4. Select: `docs/HotelManagement.postman_collection.json`
5. Click **Import**

### Set Environment Variable
1. Click gear icon ⚙️ → **"Environments"**
2. Click **"New Environment"**
3. Name: `Hotel Local`
4. Add variable:
   - Variable: `base_url`
   - Initial Value: `http://localhost:8000/api/v1`
   - Current Value: `http://localhost:8000/api/v1`
5. Click **Save**
6. Select "Hotel Local" from dropdown (top right)

### Test the API

**GET Stats:**
```
GET http://localhost:8000/api/v1/stats
```

**Create a Guest:**
```
POST http://localhost:8000/api/v1/guests
Content-Type: application/json

{
  "first_name": "Alice",
  "last_name": "Smith",
  "email": "alice@example.com",
  "phone": "+1-555-0123",
  "nationality": "American"
}
```

**Create a Booking:**
```
POST http://localhost:8000/api/v1/bookings
Content-Type: application/json

{
  "guest_id": 1,
  "room_id": 1,
  "check_in": "2026-03-20",
  "check_out": "2026-03-25",
  "adults": 2
}
```

---

## 📋 All API Endpoints

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/v1/stats` | Dashboard statistics |
| GET | `/api/v1/rooms` | List all rooms |
| POST | `/api/v1/rooms` | Create a room |
| GET | `/api/v1/rooms/{id}` | Get room details |
| PUT | `/api/v1/rooms/{id}` | Update a room |
| DELETE | `/api/v1/rooms/{id}` | Delete a room |
| GET | `/api/v1/guests` | List all guests |
| POST | `/api/v1/guests` | Create a guest |
| GET | `/api/v1/guests/{id}` | Get guest details |
| PUT | `/api/v1/guests/{id}` | Update a guest |
| DELETE | `/api/v1/guests/{id}` | Delete a guest |
| GET | `/api/v1/bookings` | List all bookings |
| POST | `/api/v1/bookings` | Create a booking |
| GET | `/api/v1/bookings/{id}` | Get booking details |
| PUT | `/api/v1/bookings/{id}` | Update booking |
| DELETE | `/api/v1/bookings/{id}` | Delete booking |

---

## 🌐 Web Pages (Browser)

| URL | Page |
|-----|------|
| http://localhost:8000/ | Dashboard |
| http://localhost:8000/rooms | Rooms list |
| http://localhost:8000/rooms/create | Add room |
| http://localhost:8000/bookings | Bookings list |
| http://localhost:8000/bookings/create | New booking |
| http://localhost:8000/guests | Guests list |
| http://localhost:8000/guests/create | Add guest |

---

## 🔧 Useful Artisan Commands

```bash
# Clear all caches (run if things look broken)
php artisan optimize:clear

# List all routes
php artisan route:list

# Reset database and re-seed
php artisan migrate:fresh --seed

# Create a new model + migration
php artisan make:model ModelName -m

# Create a new controller
php artisan make:controller NameController --resource
```

---

## ❗ Common Issues & Fixes

### "SQLSTATE: Access Denied" Error
→ Check DB_USERNAME and DB_PASSWORD in `.env`
→ Run: `php artisan config:clear`

### "Class not found" Error
→ Run: `composer dump-autoload`

### 404 on all pages
→ Make sure `php artisan serve` is running

### Page shows old data
→ Run: `php artisan cache:clear`

### CSRF Token Mismatch
→ Make sure `@csrf` is in all your forms
→ Run: `php artisan config:clear`

### Windows: "php is not recognized"
→ Add PHP to PATH: Search "Environment Variables" → Edit PATH → Add `C:\xampp\php`

---

## 🚀 Features Included

- ✅ **Dashboard** — Stats cards, occupancy rate, recent bookings
- ✅ **Rooms** — CRUD, filter by status/type, card grid view
- ✅ **Bookings** — CRUD, status management, auto total calculation
- ✅ **Guests** — CRUD, search, booking history
- ✅ **REST API** — Full CRUD for all resources via Postman
- ✅ **White Theme** — Clean, professional UI with sidebar
- ✅ **MySQL** — Relational database with foreign keys
- ✅ **Postman Collection** — Ready to import and test

---

*LuxeStay Hotel Management System — Built with Laravel 11 + MySQL*
