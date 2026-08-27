# Architecture — Aadeo Vibes

## System Architecture

### Request Lifecycle

```
Browser / Client
      ↓
  HTTPS Request
      ↓
domains/aadeo.digitalrubix.site/public_html/index.php
      ↓
  config/bootstrap.php  (environment, autoloader, error handling)
      ↓
  routes/web.php        (URL routing → matches Controller@method)
      ↓
  app/Middleware/       (authentication, CSRF, rate limiting)
      ↓
  app/Controllers/      (HTTP layer — validates request, calls service)
      ↓
  app/Services/         (business logic — no SQL here)
      ↓
  app/Repositories/     (data access — PDO queries only)
      ↓
  MySQL Database
      ↓
  Response (View or JSON)
      ↓
  views/ templates or JSON API response
      ↓
  Browser renders
```

---

## Directory Structure

```
aadeo-vibes-sites/
│
├── public/                         ← Web root (publicly accessible)
│   ├── index.php                   ← Single entry point
│   ├── assets/
│   │   ├── css/
│   │   │   ├── design-system.css   ← CSS variables, tokens
│   │   │   ├── main.css            ← Customer storefront styles
│   │   │   ├── admin.css           ← Admin panel styles
│   │   │   └── components/         ← Button, card, modal, form CSS
│   │   ├── js/
│   │   │   ├── main.js             ← Customer JS
│   │   │   ├── admin.js            ← Admin JS
│   │   │   └── modules/            ← Cart, search, filters, etc.
│   │   └── images/
│   │       ├── brand/              ← Logo, favicon
│   │       └── placeholder/        ← Product placeholders
│   └── uploads/                    ← User-uploaded files (product images etc.)
│       ├── products/
│       ├── reviews/
│       └── avatars/
│
├── app/                            ← Application core (NOT publicly accessible)
│   ├── Controllers/
│   │   ├── Customer/               ← HomeController, ProductController, etc.
│   │   └── Admin/                  ← Admin\DashboardController, etc.
│   ├── Services/
│   │   ├── AuthService.php
│   │   ├── ProductService.php
│   │   ├── CartService.php
│   │   ├── OrderService.php
│   │   ├── InventoryService.php
│   │   ├── CouponService.php
│   │   ├── NotificationService.php
│   │   ├── PaymentService.php
│   │   ├── SearchService.php
│   │   └── ...
│   ├── Repositories/
│   │   ├── UserRepository.php
│   │   ├── ProductRepository.php
│   │   ├── OrderRepository.php
│   │   ├── CartRepository.php
│   │   └── ...
│   ├── Models/                     ← Simple data objects / DTOs
│   ├── Middleware/
│   │   ├── AuthMiddleware.php
│   │   ├── AdminMiddleware.php
│   │   ├── CsrfMiddleware.php
│   │   └── RateLimitMiddleware.php
│   ├── Validators/
│   │   ├── ProductValidator.php
│   │   ├── OrderValidator.php
│   │   └── ...
│   ├── Helpers/
│   │   ├── Response.php
│   │   ├── Session.php
│   │   ├── Security.php
│   │   ├── ImageHelper.php
│   │   └── ...
│   └── Core/
│       ├── Router.php
│       ├── Database.php            ← PDO singleton
│       ├── Container.php           ← Simple DI container
│       └── BaseController.php
│
├── config/
│   ├── bootstrap.php               ← Entry bootstrap
│   ├── app.php                     ← App configuration
│   ├── database.php                ← DB config (reads from .env)
│   ├── mail.php
│   └── constants.php
│
├── database/
│   ├── migrations/                 ← SQL migration files (numbered)
│   ├── seeds/                      ← Sample data for development
│   └── schema/
│       └── schema.sql              ← Full current schema snapshot
│
├── routes/
│   ├── web.php                     ← Customer-facing routes
│   └── admin.php                   ← Admin panel routes
│
├── views/
│   ├── customer/
│   │   ├── layouts/
│   │   │   ├── main.php            ← Main customer layout (header + footer)
│   │   │   └── minimal.php         ← For auth pages
│   │   ├── home/
│   │   ├── products/
│   │   ├── cart/
│   │   ├── checkout/
│   │   ├── account/
│   │   ├── orders/
│   │   ├── auth/
│   │   └── errors/
│   ├── admin/
│   │   ├── layouts/
│   │   │   └── admin.php           ← Admin layout (sidebar + topbar)
│   │   ├── dashboard/
│   │   ├── products/
│   │   ├── orders/
│   │   ├── customers/
│   │   ├── inventory/
│   │   ├── coupons/
│   │   ├── reports/
│   │   ├── settings/
│   │   └── staff/
│   └── components/
│       ├── header.php
│       ├── footer.php
│       ├── product-card.php
│       ├── pagination.php
│       ├── breadcrumb.php
│       ├── flash-message.php
│       └── ...
│
├── storage/
│   ├── logs/                       ← Application logs
│   ├── cache/                      ← File-based cache
│   └── sessions/                   ← PHP session files (optional)
│
├── tests/                          ← Test files
│
├── docs/
│   ├── requirements/
│   ├── architecture/
│   ├── database/
│   ├── modules/
│   ├── api/
│   ├── deployment/
│   └── testing/
│
├── .ai/                            ← AI project memory
├── .github/
│   └── workflows/
│       └── deploy.yml
│
├── AGENTS.md
├── README.md
├── .env.example
├── .env                            ← NEVER COMMIT (in .gitignore)
└── .gitignore
```

---

## Module Boundaries

| Module      | Controller Layer       | Service Layer          | Repository Layer        |
|-------------|------------------------|------------------------|-------------------------|
| Auth        | AuthController         | AuthService            | UserRepository          |
| Products    | ProductController      | ProductService         | ProductRepository       |
| Cart        | CartController         | CartService            | CartRepository          |
| Orders      | OrderController        | OrderService           | OrderRepository         |
| Inventory   | InventoryController    | InventoryService       | InventoryRepository     |
| Coupons     | CouponController       | CouponService          | CouponRepository        |
| Reviews     | ReviewController       | ReviewService          | ReviewRepository        |
| Search      | SearchController       | SearchService          | ProductRepository       |
| Admin       | Admin\*Controller      | Various services       | Various repositories    |
| Shipping    | ShippingController     | ShippingService        | ShippingRepository      |
| Payments    | PaymentController      | PaymentService         | PaymentRepository       |
| Notifications | —                   | NotificationService    | NotificationRepository  |

---

## Security Architecture

- All routes protected by middleware stack
- CSRF tokens on all POST/PUT/DELETE forms
- Session regeneration on login
- Password hashing: bcrypt via `password_hash()`
- PDO prepared statements exclusively
- Output escaped with `htmlspecialchars()`
- File uploads: MIME validated, size limited, renamed with UUID
- Admin routes: separate `AdminMiddleware` enforcing role checks
- Rate limiting on auth endpoints
- Security headers via `.htaccess`

---

## Payment Architecture

```
Customer places order
      ↓
OrderService::createOrder()  ← Validates cart, stock, coupon
      ↓
PaymentService::initiate()   ← Returns payment gateway URL / token
      ↓
Customer completes payment on gateway
      ↓
Gateway calls webhook → public/webhooks/payment.php
      ↓
PaymentService::handleWebhook() ← Verifies signature
      ↓
OrderService::confirmPayment() ← Updates order status
      ↓
NotificationService::send()   ← Email/SMS/WhatsApp confirmation
```

**Payment status is NEVER trusted from the browser. Webhooks only.**

---

## Notification Architecture

```
NotificationService::send($event, $recipient, $data)
      ↓
  Channel Router
    ├── EmailChannel::send()
    ├── SmsChannel::send()
    ├── WhatsAppChannel::send()
    └── InAppChannel::store()
```

All channels are swappable without changing business logic.

---

## Caching Strategy (Phase 11)

- Category tree: file cache, 1 hour TTL
- Product listings: no aggressive caching (inventory changes frequently)
- Settings: in-memory for request lifetime
- CDN for static assets and product images (future)
