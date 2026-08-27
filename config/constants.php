<?php
declare(strict_types=1);

/**
 * Application Constants
 * Do NOT put secrets here. Use .env for secrets.
 */

// Order statuses
define('ORDER_STATUS_PENDING',            'pending');
define('ORDER_STATUS_CONFIRMED',          'confirmed');
define('ORDER_STATUS_PROCESSING',         'processing');
define('ORDER_STATUS_PACKED',             'packed');
define('ORDER_STATUS_SHIPPED',            'shipped');
define('ORDER_STATUS_DELIVERED',          'delivered');
define('ORDER_STATUS_CANCELLED',          'cancelled');
define('ORDER_STATUS_RETURNED',           'returned');
define('ORDER_STATUS_REFUNDED',           'refunded');
define('ORDER_STATUS_EXCHANGE_REQUESTED', 'exchange_requested');
define('ORDER_STATUS_EXCHANGE_COMPLETED', 'exchange_completed');
define('ORDER_STATUS_FAILED',             'failed');

// Payment statuses
define('PAYMENT_PENDING',   'pending');
define('PAYMENT_PAID',      'paid');
define('PAYMENT_FAILED',    'failed');
define('PAYMENT_REFUNDED',  'refunded');

// User roles
define('ROLE_CUSTOMER',          'customer');
define('ROLE_ADMIN',             'admin');
define('ROLE_STAFF',             'staff');

// Product statuses
define('PRODUCT_DRAFT',     'draft');
define('PRODUCT_PUBLISHED', 'published');
define('PRODUCT_ARCHIVED',  'archived');

// Review statuses
define('REVIEW_PENDING',   'pending');
define('REVIEW_APPROVED',  'approved');
define('REVIEW_REJECTED',  'rejected');

// Return types
define('RETURN_TYPE_RETURN',   'return');
define('RETURN_TYPE_EXCHANGE', 'exchange');

// Return statuses
define('RETURN_REQUESTED',        'requested');
define('RETURN_APPROVED',         'approved');
define('RETURN_REJECTED',         'rejected');
define('RETURN_PROCESSING',       'processing');
define('RETURN_COMPLETED',        'completed');
define('RETURN_REFUND_INITIATED', 'refund_initiated');
define('RETURN_REFUNDED',         'refunded');

// Upload
define('ALLOWED_IMAGE_MIMES', ['image/jpeg', 'image/png', 'image/webp', 'image/gif']);
define('MAX_UPLOAD_SIZE',      5 * 1024 * 1024); // 5MB

// Pagination
define('DEFAULT_PER_PAGE',      24);
define('ADMIN_DEFAULT_PER_PAGE', 20);

// Cart
define('MAX_CART_ITEM_QTY', 10);

// Low stock threshold default
define('DEFAULT_LOW_STOCK_THRESHOLD', 5);

// Currency
define('CURRENCY_SYMBOL', '₹');
define('CURRENCY_CODE',   'INR');

// Order number prefix
define('ORDER_PREFIX', 'AV');
