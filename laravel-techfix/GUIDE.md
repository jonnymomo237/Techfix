# TechFix Laravel – Complete Setup & Backend Guide

## 🔑 Admin Credentials (Unique – Only One Admin)
| Field    | Value                          |
|----------|-------------------------------|
| Email    | jordandongmo93@gmail.com       |
| Password | Admin@TechFix2024              |
| Role     | admin (cannot be registered)   |

> **Admin uniqueness is enforced**: the seeder checks `User::adminExists()` before creating the admin, and `RegisterController` only allows `client` or `technician` roles — admin can never be created via the registration form.

---

## ✅ PART 1 — Setup in VSCode (Step-by-Step)

### Prerequisites
Install these first if you don't have them:
- **PHP 8.1+** → https://www.php.net/downloads
- **Composer** → https://getcomposer.org/download/
- **MySQL 8** → https://dev.mysql.com/downloads/ (or use XAMPP/Laragon)
- **Node.js 18+** → https://nodejs.org
- **VSCode** with extensions: PHP Intelephense, Laravel Blade Snippets

---

### Step 1 – Get the Project Files

Copy all files from `laravel-techfix/` into your local folder:
```
C:\Users\jorda\Techfix\
```

Your folder should look like this:
```
C:\Users\jorda\Techfix\
├── app/
├── bootstrap/
├── database/
├── resources/
├── routes/
├── composer.json
├── .env.example
└── ...
```

---

### Step 2 – Install Laravel (if starting fresh)

Open terminal in `C:\Users\jorda\Techfix\` and run:
```bash
composer create-project laravel/laravel . "11.*"
```

Then REPLACE these folders/files with what you downloaded:
- `app/Http/Controllers/` (all controllers)
- `app/Http/Middleware/` (3 middleware files)
- `app/Models/` (all models)
- `app/Providers/AppServiceProvider.php`
- `bootstrap/app.php`
- `database/migrations/` (all migration files)
- `database/seeders/` (both seeders)
- `resources/views/` (all blade views)
- `routes/web.php` and `routes/api.php`

---

### Step 3 – Create the MySQL Database

Open MySQL Workbench or phpMyAdmin and run:
```sql
CREATE DATABASE techfix_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

---

### Step 4 – Configure .env

```bash
cp .env.example .env
```

Then edit `.env`:
```
APP_NAME="TechFix Marketplace"
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=techfix_db
DB_USERNAME=root
DB_PASSWORD=your_mysql_password
```

---

### Step 5 – Install Dependencies & Setup

```bash
composer install
php artisan key:generate
php artisan migrate
php artisan db:seed
```

After seeding, you'll see:
```
✅ Admin created: jordandongmo93@gmail.com / Admin@TechFix2024
✅ 10 categories seeded.
```

---

### Step 6 – Start the Server

```bash
php artisan serve
```

Open your browser: **http://127.0.0.1:8000**

---

## ✅ PART 2 – Testing Every Page

### Login Flow
| URL | Expected Result |
|-----|----------------|
| `/` | Landing page with categories and featured technicians |
| `/login` | Login form |
| `/register` | Register form (client or technician only) |

### Admin Dashboard (login as Jordan Dongmo)
| URL | Page |
|-----|------|
| `/admin/dashboard` | Stats: revenue, bookings, pending techs |
| `/admin/technicians` | List all technicians + search/filter |
| `/admin/technicians/pending` | Approve or reject pending techs |
| `/admin/clients` | List all clients |
| `/admin/bookings` | All bookings with status filter |
| `/admin/payments` | Revenue + commission report |
| `/admin/reviews` | Moderate reviews |
| `/admin/settings` | Admin profile settings |

### Client Dashboard (register as client)
| URL | Page |
|-----|------|
| `/client/dashboard` | Stats + recent bookings |
| `/client/technicians` | Browse + search + filter technicians |
| `/client/technicians/{id}` | Technician profile + services |
| `/client/book/{tech}/{service}` | Booking form |
| `/client/bookings` | My bookings list |
| `/client/bookings/{id}/payment` | Payment page |
| `/client/bookings/{id}/review` | Leave review (completed bookings) |

### Technician Dashboard (register as technician)
| URL | Page |
|-----|------|
| `/technician/dashboard` | Stats + pending requests |
| `/technician/services` | Add/edit/delete services |
| `/technician/bookings` | Accept/reject/complete bookings |
| `/technician/earnings` | Revenue + monthly breakdown |
| `/technician/profile/edit` | Update profile |

---

## ✅ PART 3 – Complete Backend Logic Guide

### How Role Redirects Work

After login, `LoginController` calls `$user->getDashboardRoute()` which returns:
- Admin → `/admin/dashboard`
- Technician → `/technician/dashboard`
- Client → `/client/dashboard`

### Middleware Protection

Routes are protected by three middleware aliases defined in `bootstrap/app.php`:

```php
'admin'      => AdminMiddleware::class,
'technician' => TechnicianMiddleware::class,
'client'     => ClientMiddleware::class,
```

Each middleware checks `auth()->user()->role` and returns 403 if wrong.

### Admin Uniqueness Enforcement

Two layers of protection:

**Layer 1 – RegisterController**: Only allows `client` or `technician`:
```php
'role' => 'required|in:client,technician',  // admin NOT in list
```

**Layer 2 – AdminUserSeeder**: Checks before creating:
```php
if (!User::adminExists()) {
    // create admin
} else {
    // skip
}
```

### Booking Status Flow

```
pending → confirmed → in_progress → completed
       → rejected
       → cancelled (by client)
```

### Payment Commission

10% commission is calculated automatically:
```php
$commission        = $amount * 0.10
$technician_payout = $amount - $commission
```

### Adding a New Feature (Example: Email Notifications)

1. Create a Mailable:
```bash
php artisan make:mail BookingConfirmation
```

2. In `ClientController::storeBooking()`, after `Booking::create(...)`:
```php
Mail::to($booking->technician->email)->send(new BookingConfirmation($booking));
```

3. Configure SMTP in `.env`:
```
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your@gmail.com
MAIL_PASSWORD=your_app_password
MAIL_ENCRYPTION=tls
```

### Adding Password Change to Admin Settings

In `routes/web.php`, add:
```php
Route::put('/admin/settings/password', [AdminController::class, 'updatePassword'])->name('admin.settings.password');
```

In `AdminController`:
```php
public function updatePassword(Request $request) {
    $request->validate([
        'current_password' => 'required',
        'password' => ['required', 'confirmed', Password::min(8)],
    ]);
    if (!Hash::check($request->current_password, auth()->user()->password)) {
        return back()->withErrors(['current_password' => 'Current password is incorrect.']);
    }
    auth()->user()->update(['password' => Hash::make($request->password)]);
    return back()->with('success', 'Password updated.');
}
```

### Adding Stripe Payments

1. Install Stripe:
```bash
composer require stripe/stripe-php
```

2. Add to `.env`:
```
STRIPE_KEY=pk_test_...
STRIPE_SECRET=sk_test_...
```

3. Replace `processPayment()` in `ClientController` with:
```php
\Stripe\Stripe::setApiKey(config('services.stripe.secret'));
$intent = \Stripe\PaymentIntent::create([
    'amount'   => $booking->total_amount * 100, // XAF in cents
    'currency' => 'xaf',
]);
// Return client_secret to front-end...
```

### Common Artisan Commands You'll Use

```bash
php artisan migrate:fresh --seed    # Reset DB and re-seed
php artisan make:controller Foo     # New controller
php artisan make:model Bar -m       # New model + migration
php artisan tinker                  # Interactive REPL
php artisan route:list              # See all routes
php artisan route:clear             # Clear route cache after editing routes
php artisan route:cache             # Cache routes for production
php artisan cache:clear             # Clear all caches
php artisan config:clear
php artisan view:clear
```

---

## 🎨 Design Customization

The primary color `#06BBCC` is used as a CSS variable `--tf` in all blade views.
To change the color globally, search for `#06BBCC` across all view files and replace.

Bootstrap Icons CDN is loaded in every layout — browse icons at:
https://icons.getbootstrap.com/

---

## 📁 File Map Quick Reference

| File | Purpose |
|------|---------|
| `routes/web.php` | All URL routes |
| `bootstrap/app.php` | Middleware aliases |
| `app/Models/User.php` | User model + `adminExists()` |
| `app/Models/Booking.php` | Booking statuses + helpers |
| `app/Http/Controllers/Admin/AdminController.php` | All admin actions |
| `app/Http/Controllers/Client/ClientController.php` | Browse, book, pay, review |
| `app/Http/Controllers/Technician/TechnicianController.php` | Services, bookings, earnings |
| `database/seeders/AdminUserSeeder.php` | Seeds admin + categories |
| `resources/views/layouts/app.blade.php` | Main dashboard layout with sidebar |
| `resources/views/layouts/guest.blade.php` | Auth pages layout |

---

*TechFix Marketplace — Jordan Dongmo (jordandongmo93@gmail.com)*
