# Modules — Aadeo Vibes

## Module Map

| Module        | Status         | Phase | Description                              |
|---------------|----------------|-------|------------------------------------------|
| Auth          | ⬜ Not started  | 2     | Registration, login, sessions, password  |
| Admin Core    | ⬜ Not started  | 3     | Admin layout, roles, permissions         |
| Categories    | ⬜ Not started  | 4     | Category tree management                 |
| Brands        | ⬜ Not started  | 4     | Brand management                         |
| Products      | ⬜ Not started  | 4     | Product CRUD, variants, images           |
| Inventory     | ⬜ Not started  | 8     | Stock levels, transactions, alerts       |
| Homepage      | ⬜ Not started  | 5     | Home page sections                       |
| Listing       | ⬜ Not started  | 5     | Category/search listing + filters        |
| Product PDP   | ⬜ Not started  | 5     | Product detail page                      |
| Search        | ⬜ Not started  | 5     | Full-text search + suggestions           |
| Wishlist      | ⬜ Not started  | 5     | Add/remove/persist wishlist              |
| Cart          | ⬜ Not started  | 6     | Cart management                          |
| Checkout      | ⬜ Not started  | 6     | Multi-step checkout                      |
| Orders        | ⬜ Not started  | 7     | Order lifecycle management               |
| Shipping      | ⬜ Not started  | 7     | Shipping methods and tracking            |
| Returns       | ⬜ Not started  | 7     | Return/exchange workflow                 |
| Reviews       | ⬜ Not started  | 5+    | Ratings, reviews, moderation             |
| Coupons       | ⬜ Not started  | 9     | Coupon creation and validation           |
| Notifications | ⬜ Not started  | 9     | In-app, email, SMS, WhatsApp channels    |
| Analytics     | ⬜ Not started  | 10    | Reports and dashboards                   |
| Media         | ⬜ Not started  | 4+    | File upload management                   |
| Settings      | ⬜ Not started  | 3     | Configurable store settings              |
| Audit         | ⬜ Not started  | 3     | Admin action audit trail                 |

---

## Module Detail: Auth

**Files:**
- `app/Controllers/Customer/AuthController.php`
- `app/Services/AuthService.php`
- `app/Repositories/UserRepository.php`
- `app/Middleware/AuthMiddleware.php`
- `app/Middleware/AdminMiddleware.php`
- `views/customer/auth/login.php`
- `views/customer/auth/register.php`
- `views/customer/auth/forgot-password.php`
- `views/customer/auth/reset-password.php`

**Routes:**
- GET/POST `/login`
- GET/POST `/register`
- POST `/logout`
- GET/POST `/forgot-password`
- GET/POST `/reset-password/{token}`

**Database tables:** `users`, `password_resets`

---

## Module Detail: Products

**Files:**
- `app/Controllers/Admin/ProductController.php`
- `app/Controllers/Customer/ProductController.php`
- `app/Services/ProductService.php`
- `app/Repositories/ProductRepository.php`
- `views/admin/products/`
- `views/customer/products/`

**Database tables:** `products`, `product_images`, `product_variants`, `product_attributes`

---

## Module Detail: Cart

**Files:**
- `app/Controllers/Customer/CartController.php`
- `app/Services/CartService.php`
- `app/Repositories/CartRepository.php`
- `views/customer/cart/index.php`
- `public/assets/js/modules/cart.js`

**Database tables:** `carts`, `cart_items`

**Key behaviors:**
- Guest carts stored by session_id
- Merge guest cart into user cart on login
- Stock validation on add and on checkout
- Price snapshot at time of adding

---

## Module Detail: Orders

**Database tables:** `orders`, `order_items`, `order_addresses`, `order_status_history`, `payments`, `shipments`

**Order Status Flow:**
```
pending → confirmed → processing → packed → shipped → delivered
                ↓
           cancelled
                ↓
          returned → refunded
```
