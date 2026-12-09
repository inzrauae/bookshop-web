# Deen The Bookman: online bookshop

The online shop for **Deen The Bookman** (since 1983): *handpicked books from around the world, with used, new and bargain titles for every reader.*

- Built with **Laravel 12** (PHP 8.2+) and MySQL.
- Runs on ordinary **cPanel shared hosting**, with no Node build step, queue worker or cron job.
- For going live, see **[DEPLOY-CPANEL.md](DEPLOY-CPANEL.md)**.

## Features

### Storefront

- **Home page:** hero slider, categories, best sellers, new arrivals, used finds, bargain corner, pop-up sale notice, reviews, blog posts and FAQ.
- **Shop:** search with live suggestions, filters (condition, price, in stock), sorting, category pages and pagination.
- **Book pages:** condition badge, discount, stock status and related books, plus Add to cart, Buy now, Order on WhatsApp and Save to wishlist buttons.
- **Cart:** stored in the session. Prices and stock are always re-read from the database.
- **Checkout:**
  - guest or logged-in, with all 25 Sri Lankan districts;
  - Cash on Delivery or Bank Transfer;
  - free delivery over a limit you set;
  - stock is locked and checked again when the order is placed.
- **Order tracking** by order number plus email or phone.
- **Customer accounts:** registration, login and password reset by email, order history, cancelling pending orders (stock goes back automatically), profile and wishlist.
- **Pages:** About, Contact (form plus map), FAQ, Shipping & Returns, Privacy, Terms and Blog.
- **SEO:** `sitemap.xml`, `robots.txt`, meta tags and book structured data.
- **Mobile-first layout** with a bottom tab bar and a WhatsApp button.

### Admin panel (`/admin`)

- **Dashboard:** revenue, pending orders, low-stock list and recent orders.
- **Books:** photo upload, or a generated cover when there is no photo.
- **Categories.**
- **Orders:**
  - update status, payment status and tracking number;
  - email the customer;
  - print invoice;
  - WhatsApp the customer.
- **Customers:** order history; promote to admin.
- **Messages** from the contact form, **Blog** posts, **Reviews** and **Newsletter** subscribers (CSV export).
- **Settings:** two phone numbers, WhatsApp, email, address, bank details, delivery fee, free-delivery limit, social links, map, next pop-up sale and texts.

### Emails

- Order confirmation, to the customer and to the shop.
- Order status updates.
- Contact-form notifications.

## Running it on your computer

Requirements: PHP 8.2+ and Composer.

```bash
composer install
cp .env.example .env          # then set DB_CONNECTION=sqlite, APP_ENV=local, APP_DEBUG=true, MAIL_MAILER=log
php artisan key:generate
php artisan migrate --seed    # categories
php artisan db:seed --class=DemoSeeder   # optional sample books, posts and reviews
php artisan shop:admin admin@example.com --password=password123
php artisan serve
```

Open http://127.0.0.1:8000. The admin panel is at http://127.0.0.1:8000/admin.

## Tests

```bash
php artisan test
```

The feature tests cover:

- the storefront pages;
- cart and checkout, including stock limits, price tampering and order privacy;
- authentication and its rate limits;
- admin CRUD and permissions;
- the web installer.

## Useful commands

| Command | Purpose |
|---|---|
| `php artisan shop:admin you@example.com --password=...` | Create an admin, or reset an admin's password |
| `.\build-deploy.ps1` | Build `build/deenthebookman-deploy.zip` for cPanel |
| `php artisan optimize:clear` | Clear all caches after changing `.env` or code on the server |

## Project layout

| Path | What's there |
|---|---|
| `app/Http/Controllers` | Storefront, account and auth controllers |
| `app/Http/Controllers/Admin` | Admin panel controllers |
| `app/Services/Cart.php` | Session cart |
| `app/Services/OrderService.php` | Order cancelling and restocking |
| `app/Models/Setting.php` | Shop settings and their defaults |
| `resources/views` | Blade templates (storefront, `admin/`, `emails/`, `errors/`) |
| `public/css`, `public/js` | Plain CSS and JS (no build step) |
| `public/uploads` | Uploaded book and blog photos (script execution blocked) |
| `design/` | The original static design mock-up (not deployed) |
