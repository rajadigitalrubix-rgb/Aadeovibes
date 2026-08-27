# Project Context — Aadeo Vibes

## What is this project?

**Aadeo Vibes** is a production-grade clothing e-commerce platform built for a real commercial
clothing business. It is not a demo or a mockup.

---

## Business Purpose

The platform allows:

**Customers to:**
- Discover and browse clothing products
- Filter by category, size, color, price, brand, rating
- View detailed product pages with image galleries and variants
- Add products to cart and wishlist
- Apply coupons and discounts
- Complete checkout with payment
- Track orders and request returns or exchanges
- Write and read product reviews
- Manage their account and addresses

**Administrators to:**
- Manage the complete product catalog (create, edit, archive, publish)
- Manage inventory across variants
- Process orders through their full lifecycle
- Manage returns, exchanges, and refunds
- Manage coupons and discount campaigns
- View sales analytics and reports
- Manage customers
- Manage staff accounts with role-based permissions
- Configure shipping methods and settings
- View audit logs

---

## Technology Stack

| Layer       | Technology                          |
|-------------|-------------------------------------|
| Frontend    | HTML5, CSS3, Vanilla JavaScript     |
| Backend     | PHP 8.x (OOP, MVC-style)            |
| Database    | MySQL                               |
| Server      | Hostinger shared/VPS hosting        |
| Deployment  | GitHub Actions → Hostinger via SCP  |

**No React, Vue, Angular, or Node.js** in the core application.
**No Bootstrap** — custom design system only.

---

## Hosting & Domain

- **Production URL:** https://aadeo.digitalrubix.site/
- **Server IP:** 147.93.23.184
- **SSH Port:** 65002
- **Hostinger Username:** u406313474
- **Deploy Path:** domains/aadeo.digitalrubix.site/public_html
- **Database:** u406313474_aadeo (ONLY this database — no others)

---

## Repository

- **GitHub:** https://github.com/abhijeetpandeywork/aadeo-vibes-sites
- **Main Branch:** main (auto-deploys to Hostinger on push)

---

## Brand Identity

- **Brand Name:** Aadeo Vibes
- **Category:** Fashion / Clothing E-Commerce
- **Design Tone:** Premium, Modern, Elegant, Fashion-oriented
- **Target Audience:** Fashion-conscious shoppers (men, women, kids)
- **Key Differentiator:** Premium UX that rivals established fashion brands

---

## Design Philosophy

- NO generic Bootstrap-style layouts
- NO cheap template appearance
- NO unnecessary animations
- YES to purposeful micro-interactions
- YES to mobile-first responsive design
- YES to semantic, accessible HTML
- YES to fast loading times
- YES to ethical UX (no dark patterns, no fake urgency, no fake reviews)

---

## Architecture Pattern

```
HTTP Request
    ↓
public/index.php (Entry Point)
    ↓
routes/ (URL Routing)
    ↓
app/Controllers/ (HTTP layer)
    ↓
app/Services/ (Business logic)
    ↓
app/Repositories/ (Data access)
    ↓
MySQL Database
```

---

## Key Constraints

1. PHP 8.x and MySQL only — no Node.js runtime dependency
2. Must run on standard Hostinger PHP hosting
3. PDO with prepared statements exclusively
4. All secrets in `.env` — never in source code
5. No other domain or database should be touched
6. Mobile-first, responsive design mandatory
7. Security: CSRF, XSS, SQL injection protection mandatory

---

## Project Started

Date: 2026-08-27
Initial Developer: Aadeo Vibes Team + AI Assistant (Antigravity)
