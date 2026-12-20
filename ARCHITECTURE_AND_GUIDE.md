# AAND Perfumes — Complete Architecture, User Manual & Technical Report

**Project Root:** `WebProject-AANDPerfumes`  
**Stack:** Laravel 13 (PHP 8.3+), MySQL, Blade, Vite 8, React 19, Tailwind CSS v4, Glisse, Barba.js, Lenis, SplitType, jQuery 3.7  
**App Name:** `AAND PERFUMES`

---

## 1. Executive Summary

AAND Perfumes is a full-stack e-commerce storefront and operations platform for selling fragrances across Pakistan. It supports:

- **Public Storefront** with a cinematic intro curtain, full-bleed looping floral video hero (Pink, Yellow, and Blue editions), Signature Trio cloud showcase, draggable center-focus Best Sellers carousel, catalog filtering, product pages with multi-variant pricing/stock, reviews, wishlist, cart, coupons, checkout (Cash on Delivery / Bank Transfer), and live order tracking.
- **Customer Account Portal** for managing orders, cancellations, saved shipping addresses, profile details, and passwords.
- **Store Manager Portal** for fulfilling assigned orders (viewing pending orders and marking them `pending` or `delivered`).
- **Admin Panel** for full store operations: dashboard analytics, orders & assignment, invoices, products & variants, categories, inventory & logs, coupons, banners, customers, reviews, contact messages, CMS pages, store managers, reports, and global settings.

---

## 2. System Architecture Overview

```mermaid
flowchart TB
    Browser["Browser (Desktop / Mobile)"]
    subgraph Frontend["Frontend Layer"]
        Blade["Blade Templates (SSR)"]
        React["React Islands (Vite Bundle)"]
        LegacyJS["main.js (jQuery Delegated Handlers)"]
        CSS["app.css (Tailwind v4 + Glisse) + style.css"]
        Assets["public/assets/ (hero videos, bottles, clouds, branch)"]
    end

    subgraph Backend["Laravel 13 Backend"]
        MW["Middleware: SecurityHeaders, Throttle, EnsureRole"]
        Routes["routes/web.php"]
        Ctrls["Controllers (Storefront, Account, Store, Admin, Ajax)"]
        Helpers["app/Support/helpers.php (Caching, Cart, Stock, Money)"]
        Models["17 Eloquent Models"]
    end

    subgraph Data["Persistence & Infrastructure"]
        MySQL[("MySQL Database (aand_perfumes)")]
        Cache[("Cache Store (database)")]
        Sessions[("Sessions Table (database)")]
        Uploads["public/uploads/ (product & banner images)"]
    end

    Browser <-->|"HTTP / HTML / JSON"| MW
    MW --> Routes --> Ctrls
    Ctrls --> Helpers
    Ctrls --> Models
    Models --> MySQL
    Helpers --> Cache
    Routes --> Sessions
    Ctrls --> Blade
    Blade --> React
    Blade --> LegacyJS
    Blade --> CSS
    Blade --> Assets
    Blade --> Uploads
```

### Hybrid Rendering Strategy
1. **Server-Side Rendering (Blade)** handles routing, SEO metadata, authentication state, cart/account/admin views, and initial data hydration via JSON `data-props` attributes.
2. **React Islands** (`resources/js/app.jsx`) mount onto specific DOM containers:
   - `#cinematic-intro-root` → `CinematicIntro.jsx` (homepage only)
   - `#liquid-navbar-root` → `LiquidNavbar.jsx` (persistent across Barba transitions)
   - `#hero-stage-root` → `HeroStage.jsx` (homepage only)
3. **Vanilla/jQuery Enhancements** (`public/assets/js/main.js`) use **delegated event listeners** (`$(document).on(...)`) for variant pricing, quantity controls, Add to Cart, Cart updates/removals, Wishlist toggles, Newsletter signups, and confirm dialogs—keeping interactions working seamlessly after Barba.js transitions.
4. **Motion & UX Layer**:
   - **Barba.js (`@barba/core`)** provides soft blur/scale transitions between storefront pages, including `/cart`, `/wishlist`, and `/account` (`cacheIgnore: true` so cart/account HTML is always fresh).
   - **Lenis** provides inertial smooth wheel scrolling.
   - **SplitType** drives masked top-down character reveals on hero and section headings.
   - **Custom Carousel Engine** (`initBestSellerCarousel`) provides pointer-drag momentum scrolling with dynamic center-card scaling.

---

## 3. Folder & File Structure

```text
WebProject-AANDPerfumes/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── HomeController.php            # Homepage data (banners, cats, featured, new, reviews)
│   │   │   ├── ShopController.php            # Catalog filtering, sorting, product detail, reviews
│   │   │   ├── CartController.php            # Cart, coupons, checkout, transactional order creation
│   │   │   ├── AjaxController.php            # JSON endpoints: cart, wishlist, newsletter
│   │   │   ├── AuthController.php            # Customer login/register/logout/password reset
│   │   │   ├── AccountController.php         # Customer dashboard, orders, addresses, profile
│   │   │   ├── OrderTrackController.php      # Public order tracking by order_no + email/phone
│   │   │   ├── WishlistController.php        # Saved wishlist page
│   │   │   ├── PageController.php            # CMS static pages & contact form submission
│   │   │   ├── StoreController.php           # Store Manager dashboard & assigned orders
│   │   │   └── Admin/
│   │   │       ├── AuthController.php        # Staff login/logout
│   │   │       ├── DashboardController.php   # Admin overview metrics
│   │   │       ├── OrderController.php       # Order listing, status, payment, assign, invoice
│   │   │       ├── ProductController.php     # Product & variant CRUD
│   │   │       ├── CatalogController.php     # Categories, inventory & logs, coupons, banners
│   │   │       ├── EngagementController.php  # Customers, reviews, messages, pages, store managers
│   │   │       └── ReportController.php      # Reports, global settings, admin password
│   │   └── Middleware/
│   │       ├── EnsureRole.php                # Role-based access & active account enforcement
│   │       └── SecurityHeaders.php           # CSP, X-Frame-Options, nosniff, Referrer & Permissions policies
│   ├── Models/                               # 17 Eloquent models
│   ├── Providers/
│   │   └── AppServiceProvider.php            # Named rate limiters (ajax, auth, checkout, contact)
│   └── Support/
│       └── helpers.php                       # money(), setting(), nav_categories(), icon(), cart & stock helpers
├── bootstrap/
│   └── app.php                               # Registers SecurityHeaders & 'role' middleware alias
├── database/
│   └── migrations/
│       ├── 0001_01_01_000000_create_users_table.php
│       ├── 0001_01_01_000001_create_cache_table.php
│       ├── 0001_01_01_000002_create_jobs_table.php
│       └── 2026_12_15_000001_create_store_tables.php
├── public/
│   ├── assets/
│   │   ├── css/style.css                     # Shared storefront base styles (Canela + DM Sans)
│   │   ├── js/main.js                        # Delegated AJAX cart, wishlist, variant, newsletter logic
│   │   ├── hero/                             # pink/yellow/blue .mp4 videos & bottle .png images
│   │   └── images/                           # cloud-pink/yellow/blue.jpg, pink-branch.png
│   ├── build/                                # Vite production output (manifest.json, assets/*)
│   └── uploads/                              # Admin-uploaded product & banner images
├── resources/
│   ├── css/app.css                           # Glisse, Tailwind v4, intro, navbar, hero, trio, carousel, footer
│   ├── js/
│   │   ├── app.jsx                           # Entry: Lenis, islands, SplitType, Carousel, Parallax, Barba
│   │   └── components/
│   │       ├── CinematicIntro.jsx            # Cloudy white-pink intro curtain with blurry bottom edge
│   │       ├── LiquidNavbar.jsx              # Sticky split navbar with morphing Collections dropdown
│   │       └── HeroStage.jsx                 # 3-video center-mask hero stage with mouse depth
│   └── views/                                # Blade templates (layouts, partials, storefront, account, store, admin)
├── routes/
│   └── web.php                               # All web & AJAX routes with middleware & throttles
└── vite.config.js                            # Laravel Vite + React + Tailwind v4 + Fonts
```

---

## 4. Roles & Permissions

All accounts live in the `users` table with `role` (`customer`, `store_manager`, `admin`) and `is_active` (`boolean`). Access is enforced by `App\Http\Middleware\EnsureRole` (`role:...`). If a user is inactive, they are automatically logged out.

| Capability | Guest | Customer | Store Manager | Admin |
| :--- | :---: | :---: | :---: | :---: |
| Browse home, shop, product pages, CMS pages | Yes | Yes | Yes | Yes |
| Search & filter products | Yes | Yes | Yes | Yes |
| Add/update/remove items in session cart | Yes | Yes | Yes | Yes |
| Apply coupon & place order (COD / Bank) | Yes | Yes | Yes | Yes |
| Track order (`order_no` + email/phone) | Yes | Yes | Yes | Yes |
| Submit contact form / newsletter | Yes | Yes | Yes | Yes |
| Wishlist & submit product reviews | No | Yes | Yes | Yes |
| Customer account (`/account/*`), cancel own orders | No | Yes | Yes | Yes |
| Store portal (`/store/*`) | No | No | Yes | No |
| Mark assigned orders `pending` / `delivered` | No | No | Yes | Yes |
| Admin panel (`/admin/*`) — full CRUD & settings | No | No | No | Yes |
| Manage products, categories, coupons, banners | No | No | No | Yes |
| Assign orders to store managers & print invoices | No | No | No | Yes |
| View reports & manage store managers | No | No | No | Yes |

> **Login Entry Points:**
> - **Customer Login / Register:** `/login` and `/register`
> - **Staff Login (Admin & Store Manager):** `/admin/login`

---

## 5. User Manual — How to Use the Website

### 5.1 For Guests & Customers
1. **Entering the Site (`/`)**
   - On first visit to the homepage, the cloudy white-pink **Cinematic Intro** plays with a `SplitType` reveal on the brand wordmark, then lifts upward with a blurred edge into the hero (users can also click **Enter →** to skip).
2. **Exploring the Hero Showcase**
   - Use the **3 color circles** on the left-middle (Pink, Yellow, Blue) to switch editions. The new background video expands from the exact center while all 3 videos stay continuously loaded and playing.
   - Move the cursor for subtle bottle and caption depth parallax.
   - Click **Explore scent** to open the linked product page.
3. **Browsing & Discovering**
   - Use the sticky **Navbar** (`Shop all`, morphing `Collections` dropdown, `New`, `Track order`, `Contact`, Search icon).
   - Scroll through **The Signature Trio**, drag the **Best sellers** center-focus carousel (or use the `←`/`→` arrows), browse **Shop by category**, **Discovery Experience**, **New arrivals**, and **Customer reviews**.
4. **Product Page (`/product/{slug}`)**
   - Select a size variant to update price and live stock status dynamically.
   - Adjust quantity, click **Add to cart** (updates the navbar bag count immediately), or toggle **Wishlist** (requires login).
   - Logged-in users can submit a 1–5 star review (reviews appear publicly after Admin approval).
5. **Cart & Checkout (`/cart` → `/checkout`)**
   - Update quantities or remove items (backed by live stock checks).
   - Enter a valid coupon code to apply percent or fixed discounts.
   - Complete shipping details, choose **Cash on Delivery (`cod`)** or **Bank Transfer (`bank`)**, and place the order.
   - You are redirected to `/order-success` with your unique `order_no`.
6. **Tracking Orders (`/track-order`)**
   - Enter your `order_no` plus the **email or phone number** used at checkout to view the live status timeline.
7. **Customer Account (`/account`)**
   - View order history, open individual orders, cancel eligible orders, manage saved addresses (set default/edit/delete), update profile details, and change password.

### 5.2 For Store Managers (`/store`)
1. Sign in at `/admin/login` with a `store_manager` account.
2. **Dashboard (`/store`)**: View counts for Total, Pending, Delivered, and Delivered Today orders assigned to you, plus up to 8 recent pending orders.
3. **Orders (`/store/orders`)**:
   - Filter by `All`, `Pending`, or `Delivered`.
   - Update an assigned order's status strictly between `pending` and `delivered` (orders that are `cancelled` or `returned` are locked and require Admin intervention).

### 5.3 For Admins (`/admin`)
1. Sign in at `/admin/login` with an `admin` account.
2. **Orders (`/admin/orders`)**: Inspect all orders, assign orders to store managers, update fulfillment status (`pending` → `confirmed` → `processing` → `shipped` → `out_for_delivery` → `delivered` / `cancelled` / `returned`), update payment status (`unpaid`, `paid`, `refunded`), and open printable invoices (`/admin/orders/{id}/invoice`).
3. **Catalog**:
   - **Products (`/admin/products`)**: Create/edit products, upload images, set olfactory notes (`top`, `heart`, `base`), flags (`is_featured`, `is_new`, `is_active`), and manage size variants/SKUs/prices/stock.
   - **Categories (`/admin/categories`)**: Add, sort, toggle, or delete categories.
   - **Inventory (`/admin/inventory`)**: Adjust stock quantities with automatic audit logging in `inventory_logs`.
   - **Coupons (`/admin/coupons`)**: Create percent or fixed coupons with min order, max uses, and expiry dates.
   - **Banners (`/admin/banners`)**: Manage promotional banners.
4. **Engagement & Content**:
   - **Customers (`/admin/customers`)**: View customer profiles/orders and activate/deactivate accounts.
   - **Reviews (`/admin/reviews`)**: Approve or delete customer reviews.
   - **Messages (`/admin/messages`)**: Read/mark/delete contact form submissions.
   - **Pages (`/admin/pages`)**: Edit CMS content (`faqs`, `shipping-policy`, `return-policy`, `privacy-policy`, `terms-and-conditions`, `about-us`, `contact-us`).
   - **Store Managers (`/admin/store-managers`)**: Add managers, toggle active status, reset passwords, or remove accounts.
5. **Reports & Settings**: View sales reports (`/admin/reports`), update global site settings such as announcement text, free shipping threshold, tagline, contact details, and WhatsApp number (`/admin/settings`), and update the admin password.

---

## 6. Database Schema & Entity Relationships

```mermaid
erDiagram
    users ||--o{ addresses : has
    users ||--o{ orders : places
    users ||--o{ orders : "assigned as store"
    users ||--o{ wishlists : saves
    users ||--o{ reviews : writes
    users ||--o{ inventory_logs : logs

    categories ||--o{ products : contains
    products ||--o{ product_variants : has
    products ||--o{ wishlists : in
    products ||--o{ reviews : receives
    products ||--o{ order_items : referenced_by

    product_variants ||--o{ inventory_logs : tracks
    product_variants ||--o{ order_items : ordered_as

    orders ||--|{ order_items : contains
    orders ||--o{ order_status_history : logs
```

### Key Tables (`database/migrations/`)
| Table | Purpose & Key Columns |
| :--- | :--- |
| `users` | Auth accounts: `id`, `name`, `email` (unique), `phone`, `password`, `role` (`customer`/`admin`/`store_manager`), `is_active` |
| `sessions` | Database-backed user sessions (also holds guest cart and coupon state) |
| `cache` | Database-backed application cache (`site_settings`, `nav_categories_arr`) |
| `categories` | Fragrance categories: `id`, `name`, `slug` (unique), `description`, `sort_order`, `is_active` |
| `products` | Fragrance catalog: `category_id`, `name`, `slug` (unique), `gender`, `short_desc`, `description`, `notes_top`, `notes_heart`, `notes_base`, `image`, `color`, `is_featured`, `is_new`, `is_active` |
| `product_variants` | Sizes & SKUs: `product_id`, `size_label`, `price`, `sale_price`, `stock`, `low_stock_threshold`, `sku` (unique) |
| `inventory_logs` | Stock audit trail: `variant_id`, `change_qty`, `balance_after`, `reason`, `ref`, `admin_id`, `created_at` |
| `addresses` | Customer saved addresses: `user_id`, `label`, `name`, `phone`, `address`, `city`, `province`, `postal_code`, `is_default` |
| `coupons` | Promo codes: `code` (unique), `type` (`percent`/`fixed`), `value`, `min_order`, `max_uses`, `used_count`, `expires_at`, `is_active` |
| `orders` | Order header: `order_no` (unique), `user_id`, `store_id`, shipping snapshot, `payment_method`, `payment_status`, `status` (indexed), `subtotal`, `discount`, `shipping`, `total`, `coupon_code`, `courier`, `tracking_no` |
| `order_items` | Line items snapshot: `order_id`, `product_id`, `variant_id`, `name`, `size_label`, `price`, `qty`, `line_total` |
| `order_status_history` | Timeline entries: `order_id`, `status`, `note`, `created_at` |
| `wishlists` | Saved products per user: unique `(user_id, product_id)` |
| `reviews` | Product reviews: `product_id`, `user_id`, `rating`, `comment`, `is_approved` |
| `banners` | Banner slides: `title`, `subtitle`, `button_text`, `link`, `image`, `bg_color`, `sort_order`, `is_active` |
| `pages` | CMS pages: `slug` (unique), `title`, `content` |
| `settings` | Key-value store settings: `k` (PK), `v` |
| `newsletter` | Subscribers: `email` (unique), `created_at` |
| `contact_messages` | Contact inquiries: `name`, `email`, `phone`, `message`, `is_read`, `created_at` |

---

## 7. Request Lifecycle & Core Flows

### 7.1 Standard Request Pipeline
1. Request enters `public/index.php` → Laravel HTTP Kernel.
2. Global `web` middleware runs, including session, CSRF verification, and **`SecurityHeaders`**.
3. Route-specific middleware executes (`role:...` and `throttle:...`).
4. Controller validates input, queries Eloquent models / DB transactions, and returns either a **Blade view** or a **JSON response** (`/ajax/*`).
5. On client-side navigation between storefront pages, **Barba.js** intercepts the link, fetches fresh server HTML (`cacheIgnore: true`), fades/blurs out the old container, swaps `[data-barba="container"]`, re-mounts `HeroStage`, re-initializes `SplitType`, `initBestSellerCarousel`, parallax/reveals, and runs `window.aandInitPage()`.

### 7.2 Transactional Checkout Flow

```mermaid
sequenceDiagram
    actor User
    participant Browser as Browser (Cart / Checkout)
    participant Ajax as AjaxController
    participant Cart as CartController
    participant DB as MySQL (Transaction)

    User->>Browser: Click "Add to cart"
    Browser->>Ajax: POST /ajax/cart (action=add, variant_id, qty, CSRF)
    Ajax->>DB: Check active product & variant stock
    DB-->>Ajax: Stock OK
    Ajax-->>Browser: JSON { ok: true, count, msg }
    Browser->>Browser: Update cart badge + toast

    User->>Browser: Submit /checkout form
    Browser->>Cart: POST /checkout (validated shipping & payment)
    Cart->>DB: BEGIN TRANSACTION
    loop Each cart item
        Cart->>DB: SELECT variant FOR UPDATE (lock stock)
        Cart->>DB: Verify stock >= qty
    end
    Cart->>DB: INSERT orders & order_items
    Cart->>DB: Decrement stock & INSERT inventory_logs
    Cart->>DB: Increment coupon used_count (if applied)
    Cart->>DB: INSERT order_status_history ('pending')
    Cart->>DB: Save default address (if logged-in & none exists)
    Cart->>DB: COMMIT
    Cart-->>Browser: Clear cart & coupon, redirect /order-success
```

---

## 8. Route Reference (`routes/web.php`)

### Storefront & Public
| Method | URI | Name | Middleware | Action |
| :--- | :--- | :--- | :--- | :--- |
| `GET` | `/` | `home` | `web` | `HomeController@index` |
| `GET` | `/shop` | `shop` | `web` | `ShopController@index` |
| `GET` | `/search` | — | `web` | Redirects to `shop` with query params |
| `GET` | `/product/{slug}` | `product.show` | `web` | `ShopController@show` |
| `POST` | `/product/{slug}/review` | `product.review` | `role:customer,admin,store_manager`, `throttle:contact` | `ShopController@submitReview` |
| `GET` | `/cart` | `cart` | `web` | `CartController@index` |
| `POST` | `/cart/coupon` | `cart.coupon.apply` | `web` | `CartController@applyCoupon` |
| `POST` | `/cart/coupon/remove` | `cart.coupon.remove` | `web` | `CartController@removeCoupon` |
| `GET` | `/checkout` | `checkout` | `web` | `CartController@checkoutForm` |
| `POST` | `/checkout` | `checkout.place` | `throttle:checkout` | `CartController@placeOrder` |
| `GET` | `/order-success` | `order.success` | `web` | `CartController@orderSuccess` |
| `GET` | `/track-order` | `track.order` | `web` | `OrderTrackController@index` |
| `GET` | `/wishlist` | `wishlist` | `role:customer,admin,store_manager` | `WishlistController@index` |
| `GET` | `/page/{slug}` | `page.show` | `web` | `PageController@show` |
| `POST` | `/contact` | `contact.submit` | `throttle:contact` | `PageController@submitContact` |

### AJAX Endpoints
| Method | URI | Name | Rate Limit | Action |
| :--- | :--- | :--- | :--- | :--- |
| `POST` | `/ajax/cart` | `ajax.cart` | `60/min` (`ajax`) | `AjaxController@cart` (`add`, `update`, `remove`) |
| `POST` | `/ajax/wishlist` | `ajax.wishlist` | `60/min` (`ajax`) | `AjaxController@wishlist` (toggle saved product) |
| `POST` | `/ajax/newsletter` | `ajax.newsletter` | `60/min` (`ajax`) | `AjaxController@newsletter` (subscribe email) |

### Authentication & Account
- **Customer Auth:** `GET/POST /login`, `GET/POST /register`, `GET/POST /logout`, `GET/POST /forgot-password`, `GET/POST /reset-password` (`throttle:auth` on POST actions).
- **Customer Account (`/account/*`):** `role:customer,admin,store_manager` — dashboard, orders, order detail, cancel order, addresses CRUD/default, profile update, password update.
- **Staff Auth:** `GET/POST /admin/login` (`throttle:auth`), `GET /admin/logout`.

### Store Manager (`/store/*`, `role:store_manager`)
- `GET /store` (`store.dashboard`)
- `GET /store/orders` (`store.orders.index`)
- `POST /store/orders` (`store.orders.update`)

### Admin Panel (`/admin/*`, `role:admin`)
- Dashboard (`/admin`)
- Orders (`/admin/orders`, assign, show, status, payment, invoice)
- Products (`/admin/products`, toggle, delete, edit, save)
- Categories (`/admin/categories`, save, delete)
- Inventory (`/admin/inventory`, adjust, log)
- Coupons (`/admin/coupons`, save, delete)
- Banners (`/admin/banners`, save, delete)
- Customers (`/admin/customers`, toggle, show)
- Reviews (`/admin/reviews`, approve, delete)
- Messages (`/admin/messages`, read, delete)
- Pages (`/admin/pages`, save)
- Store Managers (`/admin/store-managers`, add, toggle, password, delete)
- Reports & Settings (`/admin/reports`, `/admin/settings`, password)

---

## 9. Security, Optimization & Reliability

- **HTTP Security Headers (`app/Http/Middleware/SecurityHeaders.php`):**
  - `X-Frame-Options: SAMEORIGIN`
  - `X-Content-Type-Options: nosniff`
  - `Referrer-Policy: strict-origin-when-cross-origin`
  - `Permissions-Policy: camera=(), microphone=(), geolocation=()`
  - `Content-Security-Policy` restricting script/style/font/img/connect sources (with local Vite origins allowed only in `local` env).
- **Rate Limiting (`app/Providers/AppServiceProvider.php`):**
  - `ajax`: 60 requests/min (by user ID or IP)
  - `checkout`: 15 requests/min (by user ID or IP)
  - `auth`: 10 requests/min (by IP)
  - `contact`: 5 requests/min (by IP)
- **Input Sanitization & Validation:**
  - Server-side validation on all forms (checkout phone regex, email format, max lengths).
  - SQL `LIKE` wildcards (`\`, `%`, `_`) escaped and search query length clamped in `ShopController`.
  - Contact form inputs stripped of HTML tags and null bytes in `PageController`.
  - CSRF tokens enforced on all POST and AJAX requests (`X-CSRF-TOKEN` header + `_token`).
- **Concurrency & Inventory Safety:**
  - Checkout wraps stock validation, order creation, stock deduction, inventory logging, and coupon increment in `DB::transaction()` with `lockForUpdate()` to prevent overselling.
- **Caching (`app/Support/helpers.php`):**
  - `setting()` caches key-value settings for 300s (`site_settings`).
  - `nav_categories()` caches plain arrays (`nav_categories_arr`) for 300s to avoid Eloquent `Collection` unserialization issues.
  - `clear_setting_cache()` clears both caches when settings/categories change.

---

## 10. UI & Design System Summary

- **Typography:** `Canela` (with `Cormorant Garamond` fallback) for display headings and `DM Sans` for UI/body text.
- **Palette:** Warm alabaster (`#faf8f5`), soft linen (`#f2efe9`), blush-ivory announcement strip (`#f4e8ea`), obsidian ink (`#151412`), and subtle dusty-pink cloudy accents (`#f0dfe3` footer, `cloud-pink.jpg` / `cloud-yellow.jpg` / `cloud-blue.jpg`).
- **Key Homepage Modules:**
  1. `CinematicIntro`: Cloudy white-pink curtain with `SplitType` reveal and blurred trailing edge.
  2. `LiquidNavbar`: Sticky split navigation with morphing `Collections` dropdown and `25%–100%` bottom blur blend.
  3. `HeroStage`: Full-bleed looping floral video hero (all 3 videos permanently mounted and playing), center-origin circular mask transition (`1.1s cubic-bezier(0.85, 0, 0.08, 1)`), mouse-depth parallax, left-middle swatches, hovering centerpiece bottle, bottom-right large caption, and blurry bottom fade.
  4. **The Signature Trio**: Stationary rich pink clouds with top/bottom blur blends, transparent `pink-branch.png` accent, bold **DM Sans** + italic **Canela** headline, and 3 cloudy-backdrop cards with bottles, names, and price tags directly on the cards.
  5. **Best Sellers Carousel**: Wide, pointer-draggable slider with momentum snap and center-card zoom.
  6. **Categories, Discovery Band, New Arrivals, Reviews, Warm Pinkish Cloudy Footer** with top blur blend and oversized brand wordmark.

---

## 11. Local Setup & Build Commands

```powershell
# 1. Install dependencies (first time)
composer install
npm install

# 2. Environment & database
Copy-Item .env.example .env
php artisan key:generate
# Ensure MySQL is running on 127.0.0.1:3306 with database `aand_perfumes`
php artisan migrate

# 3. Build frontend assets
npm run build

# 4. Run development server
php artisan serve
# Optional: run Vite dev server for live reload
npm run dev

# 5. Clear application cache if needed
php artisan cache:clear
```

> **Troubleshooting Note:** If `/` returns `HTTP 500` with `SQLSTATE[HY000] [2002]`, start your local MySQL service (e.g., XAMPP or Laragon) on port `3306`, since sessions, cache, and catalog data are all stored in MySQL.
