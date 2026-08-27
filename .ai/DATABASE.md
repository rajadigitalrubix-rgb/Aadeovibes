# Database Schema — Aadeo Vibes
# Database: u406313474_aadeo
# Engine: MySQL 8.x / InnoDB
# Charset: utf8mb4 / Collation: utf8mb4_unicode_ci

## Entity Relationship Overview

```
users ──────────────────────── addresses
  │                              (user has many addresses)
  ├── orders ─── order_items ─── products
  │       │           │
  │       │           └── product_variants
  │       ├── order_addresses
  │       ├── order_status_history
  │       ├── payments
  │       └── shipments
  │
  ├── carts ── cart_items ── product_variants
  │
  ├── wishlists ── wishlist_items ── products
  │
  ├── reviews ── review_images
  │
  ├── returns ── return_items
  │
  └── notifications

products ─── product_images
         ─── product_variants (color × size)
         ─── product_attributes
         ─── inventory
         ─── inventory_transactions

categories (self-referential tree)
brands
```

---

## Table Definitions

### users
```sql
CREATE TABLE users (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    email           VARCHAR(255)    NOT NULL UNIQUE,
    phone           VARCHAR(20)     NULL,
    password_hash   VARCHAR(255)    NOT NULL,
    first_name      VARCHAR(100)    NOT NULL,
    last_name       VARCHAR(100)    NOT NULL,
    avatar          VARCHAR(500)    NULL,
    role            ENUM('customer','admin','staff') NOT NULL DEFAULT 'customer',
    status          ENUM('active','inactive','banned') NOT NULL DEFAULT 'active',
    email_verified_at TIMESTAMP     NULL,
    remember_token  VARCHAR(100)    NULL,
    created_at      TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_role (role),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### roles
```sql
CREATE TABLE roles (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(50)  NOT NULL UNIQUE,  -- 'super_admin', 'product_manager', etc.
    label       VARCHAR(100) NOT NULL,
    created_at  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### permissions
```sql
CREATE TABLE permissions (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(100) NOT NULL UNIQUE,  -- 'products.create', 'orders.refund'
    label       VARCHAR(200) NOT NULL,
    module      VARCHAR(50)  NOT NULL,
    created_at  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### role_permissions
```sql
CREATE TABLE role_permissions (
    role_id         INT UNSIGNED NOT NULL,
    permission_id   INT UNSIGNED NOT NULL,
    PRIMARY KEY (role_id, permission_id),
    FOREIGN KEY (role_id) REFERENCES roles(id) ON DELETE CASCADE,
    FOREIGN KEY (permission_id) REFERENCES permissions(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### staff (extends users for admin/staff specific data)
```sql
CREATE TABLE staff (
    id          BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id     BIGINT UNSIGNED NOT NULL UNIQUE,
    role_id     INT UNSIGNED    NOT NULL,
    notes       TEXT            NULL,
    created_at  TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (role_id) REFERENCES roles(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### categories
```sql
CREATE TABLE categories (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    parent_id       INT UNSIGNED    NULL,  -- self-referential
    name            VARCHAR(100)    NOT NULL,
    slug            VARCHAR(120)    NOT NULL UNIQUE,
    description     TEXT            NULL,
    image           VARCHAR(500)    NULL,
    sort_order      INT             NOT NULL DEFAULT 0,
    is_active       TINYINT(1)      NOT NULL DEFAULT 1,
    seo_title       VARCHAR(255)    NULL,
    seo_description VARCHAR(500)    NULL,
    created_at      TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (parent_id) REFERENCES categories(id) ON DELETE SET NULL,
    INDEX idx_parent (parent_id),
    INDEX idx_slug (slug),
    INDEX idx_active (is_active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### brands
```sql
CREATE TABLE brands (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(100) NOT NULL UNIQUE,
    slug        VARCHAR(120) NOT NULL UNIQUE,
    logo        VARCHAR(500) NULL,
    description TEXT         NULL,
    is_active   TINYINT(1)   NOT NULL DEFAULT 1,
    created_at  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_slug (slug),
    INDEX idx_active (is_active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### products
```sql
CREATE TABLE products (
    id                  BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    category_id         INT UNSIGNED    NOT NULL,
    brand_id            INT UNSIGNED    NULL,
    name                VARCHAR(300)    NOT NULL,
    slug                VARCHAR(320)    NOT NULL UNIQUE,
    sku                 VARCHAR(100)    NULL UNIQUE,
    short_description   TEXT            NULL,
    description         LONGTEXT        NULL,
    material            VARCHAR(200)    NULL,
    care_instructions   TEXT            NULL,
    weight              DECIMAL(8,2)    NULL,       -- grams
    base_price          DECIMAL(12,2)   NOT NULL,
    sale_price          DECIMAL(12,2)   NULL,
    cost_price          DECIMAL(12,2)   NULL,
    tax_rate            DECIMAL(5,2)    NOT NULL DEFAULT 0.00,
    is_featured         TINYINT(1)      NOT NULL DEFAULT 0,
    is_new_arrival      TINYINT(1)      NOT NULL DEFAULT 0,
    is_best_seller      TINYINT(1)      NOT NULL DEFAULT 0,
    badge               VARCHAR(50)     NULL,       -- 'new', 'sale', 'trending', 'limited'
    status              ENUM('draft','published','archived') NOT NULL DEFAULT 'draft',
    seo_title           VARCHAR(255)    NULL,
    seo_description     VARCHAR(500)    NULL,
    sort_order          INT             NOT NULL DEFAULT 0,
    total_sold          INT UNSIGNED    NOT NULL DEFAULT 0,
    average_rating      DECIMAL(3,2)    NOT NULL DEFAULT 0.00,
    review_count        INT UNSIGNED    NOT NULL DEFAULT 0,
    created_at          TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at          TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE RESTRICT,
    FOREIGN KEY (brand_id)    REFERENCES brands(id)     ON DELETE SET NULL,
    INDEX idx_slug       (slug),
    INDEX idx_category   (category_id),
    INDEX idx_brand      (brand_id),
    INDEX idx_status     (status),
    INDEX idx_featured   (is_featured),
    INDEX idx_new_arrival(is_new_arrival),
    INDEX idx_best_seller(is_best_seller),
    FULLTEXT idx_search  (name, short_description)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### product_images
```sql
CREATE TABLE product_images (
    id          BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    product_id  BIGINT UNSIGNED NOT NULL,
    url         VARCHAR(500)    NOT NULL,
    alt_text    VARCHAR(300)    NULL,
    sort_order  INT             NOT NULL DEFAULT 0,
    is_primary  TINYINT(1)      NOT NULL DEFAULT 0,
    color       VARCHAR(50)     NULL,  -- optional: show this image for specific color
    created_at  TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    INDEX idx_product (product_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### product_variants
```sql
CREATE TABLE product_variants (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    product_id      BIGINT UNSIGNED NOT NULL,
    sku             VARCHAR(100)    NOT NULL UNIQUE,
    color           VARCHAR(50)     NULL,
    color_code      VARCHAR(10)     NULL,  -- hex code e.g. #FF0000
    size            VARCHAR(20)     NULL,  -- XS, S, M, L, XL, XXL, 28, 30, 32...
    price           DECIMAL(12,2)   NULL,  -- NULL means use product base_price
    sale_price      DECIMAL(12,2)   NULL,
    weight          DECIMAL(8,2)    NULL,
    image_url       VARCHAR(500)    NULL,
    is_active       TINYINT(1)      NOT NULL DEFAULT 1,
    created_at      TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    INDEX idx_product (product_id),
    UNIQUE idx_variant (product_id, color, size)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### inventory
```sql
CREATE TABLE inventory (
    id                  BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    variant_id          BIGINT UNSIGNED NOT NULL UNIQUE,
    quantity_available  INT NOT NULL DEFAULT 0,
    quantity_reserved   INT NOT NULL DEFAULT 0,   -- in pending orders
    low_stock_threshold INT NOT NULL DEFAULT 5,
    allow_backorder     TINYINT(1) NOT NULL DEFAULT 0,
    updated_at          TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (variant_id) REFERENCES product_variants(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### inventory_transactions
```sql
CREATE TABLE inventory_transactions (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    variant_id      BIGINT UNSIGNED NOT NULL,
    user_id         BIGINT UNSIGNED NULL,         -- who made the change
    type            ENUM('stock_in','stock_out','adjustment','reserved','released','returned') NOT NULL,
    quantity        INT NOT NULL,                 -- positive = in, negative = out
    reason          VARCHAR(300) NULL,
    reference_id    BIGINT UNSIGNED NULL,         -- order_id or adjustment_id
    reference_type  VARCHAR(50)  NULL,            -- 'order', 'return', 'manual'
    created_at      TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (variant_id) REFERENCES product_variants(id) ON DELETE CASCADE,
    INDEX idx_variant   (variant_id),
    INDEX idx_type      (type),
    INDEX idx_created   (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### addresses
```sql
CREATE TABLE addresses (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id         BIGINT UNSIGNED NOT NULL,
    label           VARCHAR(50)     NULL,   -- 'Home', 'Work'
    first_name      VARCHAR(100)    NOT NULL,
    last_name       VARCHAR(100)    NOT NULL,
    phone           VARCHAR(20)     NOT NULL,
    address_line1   VARCHAR(300)    NOT NULL,
    address_line2   VARCHAR(300)    NULL,
    city            VARCHAR(100)    NOT NULL,
    state           VARCHAR(100)    NOT NULL,
    pincode         VARCHAR(20)     NOT NULL,
    country         VARCHAR(100)    NOT NULL DEFAULT 'India',
    is_default      TINYINT(1)      NOT NULL DEFAULT 0,
    created_at      TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### carts
```sql
CREATE TABLE carts (
    id          BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id     BIGINT UNSIGNED NULL,          -- NULL for guest carts
    session_id  VARCHAR(128)    NULL,           -- for guests
    created_at  TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at  TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_user    (user_id),
    INDEX idx_session (session_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### cart_items
```sql
CREATE TABLE cart_items (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    cart_id         BIGINT UNSIGNED NOT NULL,
    variant_id      BIGINT UNSIGNED NOT NULL,
    quantity        INT UNSIGNED    NOT NULL DEFAULT 1,
    price_snapshot  DECIMAL(12,2)   NOT NULL,  -- price at time of adding
    created_at      TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (cart_id)    REFERENCES carts(id)            ON DELETE CASCADE,
    FOREIGN KEY (variant_id) REFERENCES product_variants(id) ON DELETE CASCADE,
    UNIQUE idx_cart_variant (cart_id, variant_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### wishlists
```sql
CREATE TABLE wishlists (
    id          BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id     BIGINT UNSIGNED NOT NULL UNIQUE,
    created_at  TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### wishlist_items
```sql
CREATE TABLE wishlist_items (
    id          BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    wishlist_id BIGINT UNSIGNED NOT NULL,
    product_id  BIGINT UNSIGNED NOT NULL,
    created_at  TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (wishlist_id) REFERENCES wishlists(id)  ON DELETE CASCADE,
    FOREIGN KEY (product_id)  REFERENCES products(id)   ON DELETE CASCADE,
    UNIQUE idx_wishlist_product (wishlist_id, product_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### orders
```sql
CREATE TABLE orders (
    id                  BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_number        VARCHAR(30)     NOT NULL UNIQUE,  -- e.g. AV-20260827-00001
    user_id             BIGINT UNSIGNED NULL,             -- NULL if guest
    guest_email         VARCHAR(255)    NULL,
    status              ENUM('pending','confirmed','processing','packed','shipped','delivered','cancelled','returned','refunded','exchange_requested','exchange_completed','failed') NOT NULL DEFAULT 'pending',
    subtotal            DECIMAL(12,2)   NOT NULL,
    discount_amount     DECIMAL(12,2)   NOT NULL DEFAULT 0.00,
    coupon_id           BIGINT UNSIGNED NULL,
    coupon_code         VARCHAR(50)     NULL,
    shipping_charge     DECIMAL(12,2)   NOT NULL DEFAULT 0.00,
    tax_amount          DECIMAL(12,2)   NOT NULL DEFAULT 0.00,
    grand_total         DECIMAL(12,2)   NOT NULL,
    payment_method      VARCHAR(50)     NOT NULL DEFAULT 'cod',  -- 'cod', 'online'
    payment_status      ENUM('pending','paid','failed','refunded','partially_refunded') NOT NULL DEFAULT 'pending',
    notes               TEXT            NULL,
    created_at          TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at          TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_user       (user_id),
    INDEX idx_status     (status),
    INDEX idx_payment    (payment_status),
    INDEX idx_created    (created_at),
    INDEX idx_number     (order_number)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### order_items
```sql
CREATE TABLE order_items (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_id        BIGINT UNSIGNED NOT NULL,
    product_id      BIGINT UNSIGNED NOT NULL,
    variant_id      BIGINT UNSIGNED NOT NULL,
    product_name    VARCHAR(300)    NOT NULL,  -- snapshot
    color           VARCHAR(50)     NULL,
    size            VARCHAR(20)     NULL,
    sku             VARCHAR(100)    NULL,
    quantity        INT UNSIGNED    NOT NULL,
    unit_price      DECIMAL(12,2)   NOT NULL,
    discount        DECIMAL(12,2)   NOT NULL DEFAULT 0.00,
    total           DECIMAL(12,2)   NOT NULL,
    FOREIGN KEY (order_id)   REFERENCES orders(id)           ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id)         ON DELETE RESTRICT,
    FOREIGN KEY (variant_id) REFERENCES product_variants(id) ON DELETE RESTRICT,
    INDEX idx_order (order_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### order_addresses
```sql
CREATE TABLE order_addresses (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_id        BIGINT UNSIGNED NOT NULL UNIQUE,
    type            ENUM('shipping','billing') NOT NULL DEFAULT 'shipping',
    first_name      VARCHAR(100)    NOT NULL,
    last_name       VARCHAR(100)    NOT NULL,
    phone           VARCHAR(20)     NOT NULL,
    address_line1   VARCHAR(300)    NOT NULL,
    address_line2   VARCHAR(300)    NULL,
    city            VARCHAR(100)    NOT NULL,
    state           VARCHAR(100)    NOT NULL,
    pincode         VARCHAR(20)     NOT NULL,
    country         VARCHAR(100)    NOT NULL DEFAULT 'India',
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### order_status_history
```sql
CREATE TABLE order_status_history (
    id          BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_id    BIGINT UNSIGNED NOT NULL,
    status      VARCHAR(50)     NOT NULL,
    note        TEXT            NULL,
    created_by  BIGINT UNSIGNED NULL,   -- staff user_id or NULL for system
    created_at  TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    INDEX idx_order (order_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### payments
```sql
CREATE TABLE payments (
    id                  BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_id            BIGINT UNSIGNED NOT NULL,
    gateway             VARCHAR(50)     NOT NULL,   -- 'razorpay', 'cod', 'stripe'
    gateway_order_id    VARCHAR(200)    NULL,
    gateway_payment_id  VARCHAR(200)    NULL,
    amount              DECIMAL(12,2)   NOT NULL,
    currency            VARCHAR(10)     NOT NULL DEFAULT 'INR',
    status              ENUM('pending','success','failed','refunded') NOT NULL DEFAULT 'pending',
    raw_response        JSON            NULL,  -- store gateway response
    created_at          TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at          TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE RESTRICT,
    INDEX idx_order (order_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### coupons
```sql
CREATE TABLE coupons (
    id                  BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    code                VARCHAR(50)     NOT NULL UNIQUE,
    type                ENUM('percentage','fixed') NOT NULL,
    value               DECIMAL(12,2)   NOT NULL,
    minimum_order       DECIMAL(12,2)   NOT NULL DEFAULT 0.00,
    maximum_discount    DECIMAL(12,2)   NULL,   -- cap for percentage coupons
    usage_limit         INT UNSIGNED    NULL,   -- total uses allowed
    per_user_limit      INT UNSIGNED    NOT NULL DEFAULT 1,
    used_count          INT UNSIGNED    NOT NULL DEFAULT 0,
    is_first_order      TINYINT(1)      NOT NULL DEFAULT 0,
    applicable_to       ENUM('all','product','category') NOT NULL DEFAULT 'all',
    applicable_id       BIGINT UNSIGNED NULL,   -- product_id or category_id
    is_active           TINYINT(1)      NOT NULL DEFAULT 1,
    starts_at           TIMESTAMP       NULL,
    expires_at          TIMESTAMP       NULL,
    created_at          TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at          TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_code   (code),
    INDEX idx_active (is_active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### coupon_usages
```sql
CREATE TABLE coupon_usages (
    id          BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    coupon_id   BIGINT UNSIGNED NOT NULL,
    user_id     BIGINT UNSIGNED NOT NULL,
    order_id    BIGINT UNSIGNED NOT NULL,
    used_at     TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (coupon_id) REFERENCES coupons(id)  ON DELETE CASCADE,
    FOREIGN KEY (user_id)   REFERENCES users(id)    ON DELETE CASCADE,
    FOREIGN KEY (order_id)  REFERENCES orders(id)   ON DELETE CASCADE,
    INDEX idx_coupon (coupon_id),
    INDEX idx_user   (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### reviews
```sql
CREATE TABLE reviews (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    product_id      BIGINT UNSIGNED NOT NULL,
    user_id         BIGINT UNSIGNED NOT NULL,
    order_item_id   BIGINT UNSIGNED NULL,     -- links to verified purchase
    rating          TINYINT UNSIGNED NOT NULL, -- 1–5
    title           VARCHAR(200)    NULL,
    body            TEXT            NULL,
    is_verified     TINYINT(1)      NOT NULL DEFAULT 0,  -- verified purchase
    status          ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending',
    is_reported     TINYINT(1)      NOT NULL DEFAULT 0,
    created_at      TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id)    REFERENCES users(id)    ON DELETE CASCADE,
    UNIQUE idx_user_product (user_id, product_id),  -- one review per product
    INDEX idx_product (product_id),
    INDEX idx_status  (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### review_images
```sql
CREATE TABLE review_images (
    id          BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    review_id   BIGINT UNSIGNED NOT NULL,
    url         VARCHAR(500)    NOT NULL,
    created_at  TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (review_id) REFERENCES reviews(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### returns
```sql
CREATE TABLE returns (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_id        BIGINT UNSIGNED NOT NULL,
    user_id         BIGINT UNSIGNED NOT NULL,
    type            ENUM('return','exchange') NOT NULL,
    reason          VARCHAR(300)    NOT NULL,
    description     TEXT            NULL,
    status          ENUM('requested','approved','rejected','processing','completed','refund_initiated','refunded') NOT NULL DEFAULT 'requested',
    admin_notes     TEXT            NULL,
    refund_amount   DECIMAL(12,2)   NULL,
    created_at      TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE RESTRICT,
    FOREIGN KEY (user_id)  REFERENCES users(id)  ON DELETE RESTRICT,
    INDEX idx_order (order_id),
    INDEX idx_user  (user_id),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### return_items
```sql
CREATE TABLE return_items (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    return_id       BIGINT UNSIGNED NOT NULL,
    order_item_id   BIGINT UNSIGNED NOT NULL,
    quantity        INT UNSIGNED    NOT NULL,
    reason          VARCHAR(300)    NULL,
    evidence_image  VARCHAR(500)    NULL,
    FOREIGN KEY (return_id)     REFERENCES returns(id)     ON DELETE CASCADE,
    FOREIGN KEY (order_item_id) REFERENCES order_items(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### shipping_methods
```sql
CREATE TABLE shipping_methods (
    id                  INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name                VARCHAR(100)    NOT NULL,
    description         VARCHAR(300)    NULL,
    charge              DECIMAL(12,2)   NOT NULL DEFAULT 0.00,
    free_above          DECIMAL(12,2)   NULL,   -- free if order > this amount
    estimated_days_min  INT             NULL,
    estimated_days_max  INT             NULL,
    is_active           TINYINT(1)      NOT NULL DEFAULT 1,
    sort_order          INT             NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### shipments
```sql
CREATE TABLE shipments (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_id        BIGINT UNSIGNED NOT NULL UNIQUE,
    method_id       INT UNSIGNED    NULL,
    tracking_number VARCHAR(200)    NULL,
    courier         VARCHAR(100)    NULL,
    tracking_url    VARCHAR(500)    NULL,
    shipped_at      TIMESTAMP       NULL,
    delivered_at    TIMESTAMP       NULL,
    created_at      TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id)  REFERENCES orders(id)           ON DELETE CASCADE,
    FOREIGN KEY (method_id) REFERENCES shipping_methods(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### notifications
```sql
CREATE TABLE notifications (
    id          BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id     BIGINT UNSIGNED NOT NULL,
    type        VARCHAR(100)    NOT NULL,   -- 'order_confirmed', 'shipment_update'
    title       VARCHAR(300)    NOT NULL,
    message     TEXT            NOT NULL,
    data        JSON            NULL,       -- additional structured data
    is_read     TINYINT(1)      NOT NULL DEFAULT 0,
    created_at  TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user    (user_id),
    INDEX idx_is_read (is_read)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### audit_logs
```sql
CREATE TABLE audit_logs (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id         BIGINT UNSIGNED NULL,
    action          VARCHAR(100)    NOT NULL,   -- 'product.created', 'order.status_changed'
    entity_type     VARCHAR(50)     NULL,       -- 'product', 'order'
    entity_id       BIGINT UNSIGNED NULL,
    old_value       JSON            NULL,
    new_value       JSON            NULL,
    ip_address      VARCHAR(45)     NULL,
    user_agent      VARCHAR(500)    NULL,
    created_at      TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_user   (user_id),
    INDEX idx_action (action),
    INDEX idx_entity (entity_type, entity_id),
    INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### settings
```sql
CREATE TABLE settings (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `key`       VARCHAR(100) NOT NULL UNIQUE,
    value       LONGTEXT     NULL,
    type        VARCHAR(20)  NOT NULL DEFAULT 'string',  -- 'string','boolean','json','integer'
    group       VARCHAR(50)  NOT NULL DEFAULT 'general',
    updated_at  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### media
```sql
CREATE TABLE media (
    id          BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    filename    VARCHAR(300)    NOT NULL,
    original    VARCHAR(300)    NOT NULL,
    mime_type   VARCHAR(100)    NOT NULL,
    size        INT UNSIGNED    NOT NULL,
    path        VARCHAR(500)    NOT NULL,
    url         VARCHAR(500)    NOT NULL,
    uploaded_by BIGINT UNSIGNED NULL,
    created_at  TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (uploaded_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### password_resets
```sql
CREATE TABLE password_resets (
    id          BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    email       VARCHAR(255)    NOT NULL,
    token       VARCHAR(100)    NOT NULL,
    created_at  TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_token (token)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

---

## Indexes Strategy

- All foreign keys have corresponding indexes.
- `products` has FULLTEXT index on `name` and `short_description` for search.
- `orders` indexed on `status`, `payment_status`, `created_at` for admin queries.
- `audit_logs` indexed on `created_at` for time-based queries.

---

## Notes

- All monetary values: DECIMAL(12,2) — no floating point money.
- All timestamps: TIMESTAMP (UTC on server).
- All text user input that is displayed: must be escaped at output time.
- Deleted products in order_items are kept by RESTRICT — never hard-delete products that have orders.
