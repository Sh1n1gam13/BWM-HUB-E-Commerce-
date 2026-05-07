<div align="center">

```
██████╗ ██╗    ██╗███╗   ███╗    ██╗  ██╗██╗   ██╗██████╗ 
██╔══██╗██║    ██║████╗ ████║    ██║  ██║██║   ██║██╔══██╗
██████╔╝██║ █╗ ██║██╔████╔██║    ███████║██║   ██║██████╔╝
██╔══██╗██║███╗██║██║╚██╔╝██║    ██╔══██║██║   ██║██╔══██╗
██████╔╝╚███╔███╔╝██║ ╚═╝ ██║    ██║  ██║╚██████╔╝██████╔╝
╚═════╝  ╚══╝╚══╝ ╚═╝     ╚═╝    ╚═╝  ╚═╝ ╚═════╝ ╚═════╝ 
```

### ◈ Creative Marketplace · Full-Stack E-Commerce Platform ◈

[![Laravel](https://img.shields.io/badge/Laravel-12.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.2-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://php.net)
[![MySQL](https://img.shields.io/badge/MySQL-XAMPP-4479A1?style=for-the-badge&logo=mysql&logoColor=white)](https://www.mysql.com)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind-v4-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white)](https://tailwindcss.com)
[![Vite](https://img.shields.io/badge/Vite-7.x-646CFF?style=for-the-badge&logo=vite&logoColor=white)](https://vitejs.dev)
[![Status](https://img.shields.io/badge/Status-In%20Development-00FFFF?style=for-the-badge)](#)

</div>

---

## ✦ Overview

**BWM-HUB** is a futuristic full-stack e-commerce platform built for selling **creative products** (digital art, custom T-shirts, designs) and **professional services** (web design, logo design, graphic design, presentation design).

Engineered from the ground up with **Laravel 12**, BWM-HUB features a complete purchase flow — from browsing and cart management to multi-method checkout and admin-side order fulfillment — all wrapped in a dark, cyberpunk-inspired UI.

> *Built as a solo project demonstrating end-to-end full-stack web development.*

---

## ✦ Tech Stack

| Layer | Technology | Purpose |
|---|---|---|
| **Backend** | Laravel 12 + PHP 8.2 | MVC Framework, Business Logic |
| **Database** | MySQL via XAMPP + Eloquent ORM | Data Persistence & Relationships |
| **Auth** | Laravel Breeze 2.4 | Login · Register · Logout |
| **Frontend** | Blade Templates + Tailwind CSS v4 | Templating & Utility Styling |
| **Build** | Vite 7.x | Asset Bundling & HMR |
| **Icons** | Font Awesome 6.5 | UI Iconography |
| **Typography** | Orbitron + Rajdhani (Google Fonts) | Futuristic Design Language |

---

## ✦ Key Features

### 🛒 Storefront & Shopping
- Full **product and service catalog** with detail pages, slugs, and featured items
- **Add to Cart** with quantity controls, item updates, and cart clearing
- **Wishlist** system — save items for later
- **Search, filter by category, filter by price range, and sort** on product listings *(in progress)*

### 💳 Checkout & Payments
- Multi-method payment system:
  - **GCash** — customer uploads payment screenshot for admin verification
  - **PayPal** — same receipt-upload verification flow
  - **Cash on Delivery (COD)** — no receipt required
- Order number generation (`BWM-XXXXXXXX`)
- Order success page and full order history

### 👤 User Dashboard
- Stats overview: total orders, pending, completed
- Full **order tracking** with status updates
- **Review & rating** submission (post-purchase)
- **Notifications** system (info, success, warning, error)
- Profile editing with avatar upload *(in progress)*
- Invoice PDF download *(in progress)*

### 🔐 Admin Panel
- Dedicated admin middleware with role-based access control (`admin` / `customer`)
- **CRUD** for Products, Services, and Categories
- **Order management** — view all orders, update status (`pending → processing → completed → cancelled`), verify payments
- **User management** — view all users, ban/unban
- **Review moderation** — approve or delete submitted reviews
- Revenue & order charts *(in progress)*

---

## ✦ Database Design

BWM-HUB uses **10 relational tables** with polymorphic relationships for flexibility across products and services:

```
users ──────────────┬── orders ── order_items (polymorphic → Product | Service)
                    ├── carts        (polymorphic)
                    ├── wishlists    (polymorphic)
                    ├── reviews      (polymorphic)
                    └── notifications

categories ─────────┬── products
                    └── services
```

**Polymorphic models** (`Cart`, `Wishlist`, `Review`, `OrderItem`) allow the same table to relate to both `Product` and `Service` models — keeping the schema DRY and extensible.

---

## ✦ Architecture

BWM-HUB follows Laravel's **MVC pattern**:

```
Browser Request
     │
     ▼
routes/web.php  ──→  Middleware (Auth / AdminMiddleware)
     │
     ▼
Controller  ──→  Eloquent Model  ──→  MySQL Database
     │
     ▼
Blade View  ──→  Browser Response
```

**70+ registered routes** covering public, auth-protected, and admin-only endpoints.

---

## ✦ Project Structure

```
bwm-hub/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── HomeController.php
│   │   │   ├── ProductController.php
│   │   │   ├── ServiceController.php
│   │   │   ├── CartController.php
│   │   │   ├── CheckoutController.php
│   │   │   ├── OrderController.php
│   │   │   └── Admin/
│   │   │       ├── AdminDashboardController.php
│   │   │       ├── AdminProductController.php
│   │   │       ├── AdminOrderController.php
│   │   │       └── ... (7 admin controllers)
│   │   └── Middleware/
│   │       └── AdminMiddleware.php
│   └── Models/
│       └── User, Product, Service, Order, Cart, Wishlist, Review ...
├── database/migrations/        # 13 migration files
├── resources/views/
│   ├── layouts/app.blade.php
│   ├── components/             # navbar, footer
│   ├── products/ services/ cart/ checkout/ orders/
│   └── admin/                  # full admin panel views
└── routes/web.php              # 70+ routes
```

---

## ✦ Getting Started

### Prerequisites
- PHP 8.2+
- Composer 2.x
- Node.js + NPM
- XAMPP (Apache + MySQL)

### Installation

```bash
# 1. Clone the repository
git clone https://github.com/YOUR_USERNAME/bwm-hub.git
cd bwm-hub

# 2. Install PHP dependencies
composer install

# 3. Install JS dependencies
npm install

# 4. Configure environment
cp .env.example .env
php artisan key:generate

# 5. Set up database
# Create 'bwmhub_db' in phpMyAdmin, then:
php artisan migrate

# 6. Create storage symlink
php artisan storage:link

# 7. Start development servers (two terminals)
php artisan serve
npm run dev
```

Visit `http://127.0.0.1:8000`

**Admin credentials:**
```
Email:    admin@bwmhub.com
Password: admin123
```

---

## ✦ Roadmap

- [x] Phase 1 — Project foundation, migrations, models
- [x] Phase 2 — Auth system (Breeze), role-based middleware
- [x] Phase 3 — Futuristic UI (dark theme, Blade components, all public pages)
- [x] Phase 4 — Cart, Checkout, Orders, Wishlist, Reviews, Admin Panel (70+ routes)
- [ ] Phase 5 — Feature testing & bug fixes
- [ ] Phase 6 — Extra pages (About, Contact, FAQ), search & filters
- [ ] Phase 7 — Avatar upload, invoice PDF, star ratings, pagination
- [ ] Phase 8 — Admin charts (Chart.js), bulk actions, search in admin
- [ ] Phase 9 — Polish, mobile responsiveness, SEO, email notifications, deploy

---

## ✦ Useful Commands

```bash
php artisan serve          # Start Laravel dev server
npm run dev                # Start Vite / Tailwind compiler
php artisan migrate        # Run migrations
php artisan route:list     # View all registered routes
php artisan cache:clear    # Clear application cache
php artisan tinker         # Interactive Laravel shell
```

---

## ✦ Developer

<div align="center">

**Brent Warren Morta**

Built with Laravel 12 · PHP 8.2 · Tailwind CSS v4

*BWM-HUB — Where creativity meets commerce.*

</div>
