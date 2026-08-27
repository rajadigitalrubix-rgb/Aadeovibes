# API Documentation — Aadeo Vibes

## Overview

This application uses server-rendered PHP views for main page delivery
and lightweight internal AJAX endpoints for dynamic interactions.

All AJAX endpoints:
- Return JSON
- Require CSRF token for state-changing operations (POST/PUT/DELETE)
- Return `{success: true, data: {...}}` on success
- Return `{success: false, message: "...", errors: {...}}` on failure

---

## Authentication Endpoints

| Method | URL                  | Auth Required | Description          |
|--------|----------------------|---------------|----------------------|
| POST   | /login               | No            | Login user           |
| POST   | /register            | No            | Register user        |
| POST   | /logout              | Yes           | Logout user          |
| POST   | /forgot-password     | No            | Request reset email  |
| POST   | /reset-password      | No            | Reset password       |

---

## Cart AJAX Endpoints

| Method | URL              | Auth    | Description             |
|--------|------------------|---------|-------------------------|
| GET    | /api/cart        | No      | Get cart contents       |
| POST   | /api/cart/add    | No      | Add item to cart        |
| PUT    | /api/cart/update | No      | Update item quantity    |
| DELETE | /api/cart/remove | No      | Remove item from cart   |
| POST   | /api/cart/coupon | No      | Apply/remove coupon     |

### POST /api/cart/add
```json
Request:  { "variant_id": 123, "quantity": 1 }
Response: { "success": true, "data": { "cart_count": 3, "message": "Added to cart" } }
```

---

## Wishlist AJAX Endpoints

| Method | URL                   | Auth | Description           |
|--------|-----------------------|------|-----------------------|
| POST   | /api/wishlist/toggle  | Yes  | Add or remove product |
| GET    | /api/wishlist         | Yes  | Get wishlist items    |

---

## Search AJAX Endpoints

| Method | URL              | Auth | Description             |
|--------|------------------|------|-------------------------|
| GET    | /api/search      | No   | Full product search      |
| GET    | /api/search/suggest | No | Live search suggestions |

### GET /api/search?q=blue+jeans&page=1&limit=20
```json
{
  "success": true,
  "data": {
    "products": [...],
    "total": 48,
    "page": 1,
    "total_pages": 3
  }
}
```

---

## Product AJAX Endpoints

| Method | URL                         | Auth | Description               |
|--------|-----------------------------|------|---------------------------|
| GET    | /api/products/{id}/variants | No   | Get variant info for product |

---

## Review Endpoints

| Method | URL                        | Auth | Description          |
|--------|----------------------------|------|----------------------|
| POST   | /api/products/{id}/reviews | Yes  | Submit a review      |

---

## Notification Endpoints

| Method | URL                      | Auth | Description            |
|--------|--------------------------|------|------------------------|
| GET    | /api/notifications       | Yes  | Get notifications      |
| POST   | /api/notifications/read  | Yes  | Mark as read           |

---

## Admin AJAX Endpoints (require admin auth)

| Method | URL                              | Description                |
|--------|----------------------------------|----------------------------|
| GET    | /admin/api/dashboard/stats       | Dashboard metrics          |
| POST   | /admin/api/products/{id}/status  | Change product status      |
| POST   | /admin/api/orders/{id}/status    | Change order status        |
| POST   | /admin/api/inventory/adjust      | Manual stock adjustment    |
| GET    | /admin/api/reports/revenue       | Revenue report data        |

---

## Error Responses

```json
// Validation error
{
  "success": false,
  "message": "Validation failed",
  "errors": {
    "email": "A valid email address is required.",
    "password": "Password must be at least 8 characters."
  }
}

// Authentication required
{
  "success": false,
  "message": "Please login to continue.",
  "redirect": "/login"
}

// Server error
{
  "success": false,
  "message": "Something went wrong. Please try again."
}
```
