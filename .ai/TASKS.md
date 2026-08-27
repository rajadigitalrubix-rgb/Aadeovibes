# Tasks — Aadeo Vibes

## Active Sprint

**Current Phase:** Phase 0 — Project Foundation

---

## Phase 0 Tasks

- [x] Initialize git repository
- [x] Set up GitHub Actions CI/CD pipeline
- [x] Create AGENTS.md
- [x] Create .ai/AI_RULES.md
- [x] Create .ai/PROJECT_CONTEXT.md
- [x] Create .ai/PROJECT_STATUS.md
- [x] Create .ai/ARCHITECTURE.md
- [x] Create .ai/DATABASE.md
- [x] Create .ai/UI_DESIGN_SYSTEM.md
- [x] Create .ai/SECURITY.md
- [x] Create .ai/CODING_STANDARDS.md
- [x] Create .ai/TASKS.md (this file)
- [x] Create .ai/DECISIONS.md
- [x] Create .ai/CHANGELOG.md
- [x] Create .ai/TROUBLESHOOTING.md
- [x] Create .ai/MODULES.md
- [x] Create .ai/API_DOCUMENTATION.md
- [x] Scaffold complete project directory structure
- [x] Create .env.example
- [x] Create .gitignore
- [x] Create README.md
- [x] Create full database schema (database/schema/schema.sql)
- [x] Create .htaccess security configuration
- [x] Create PHP entry point (public/index.php)
- [x] Create config files (bootstrap, database, app, constants)
- [x] Create core PHP classes (Router, Database, BaseController)
- [x] Create design system CSS (public/assets/css/design-system.css)

---

## Phase 1 — Design System (NEXT)

- [ ] Import Google Fonts (Playfair Display + Inter)
- [ ] Build main.css customer storefront styles
- [ ] Build admin.css admin panel styles
- [ ] Create component CSS: buttons, cards, forms
- [ ] Create component CSS: navigation, header, footer
- [ ] Create component CSS: product card
- [ ] Create component CSS: modals, toasts, badges
- [ ] Create loading skeleton CSS
- [ ] Create admin sidebar and topbar components
- [ ] Build layout templates (customer main, admin layout)
- [ ] Test all components across breakpoints

---

## Phase 2 — Authentication

- [ ] Registration form + validation
- [ ] Registration controller + service
- [ ] Login form + validation
- [ ] Login controller + session management
- [ ] Logout endpoint
- [ ] Password reset flow (request + token + reset)
- [ ] AuthMiddleware (route protection)
- [ ] AdminMiddleware (admin route protection)
- [ ] Email verification architecture
- [ ] Test all auth flows

---

## Phase 3 — Admin Foundation

- [ ] Admin layout (sidebar + topbar)
- [ ] Admin dashboard (basic metrics)
- [ ] Roles & permissions CRUD
- [ ] Settings management
- [ ] Audit log viewer
- [ ] Staff management
- [ ] Test admin access control

---

## Phase 4 — Catalog

- [ ] Category CRUD (admin)
- [ ] Brand CRUD (admin)
- [ ] Product create form
- [ ] Product edit form
- [ ] Product image upload + gallery
- [ ] Product variant management (color + size matrix)
- [ ] Product publish/archive/draft flow
- [ ] Inventory initial setup per variant
- [ ] Bulk product operations
- [ ] Test all catalog operations

---

## Phase 5 — Customer Storefront

- [ ] Homepage (hero, featured, new arrivals, categories, reviews, newsletter, footer)
- [ ] Category/listing page with filters
- [ ] Product detail page (gallery, variants, add-to-cart, reviews)
- [ ] Search functionality
- [ ] Wishlist (add/remove, count)
- [ ] Breadcrumbs
- [ ] Test storefront across devices

---

## Phase 6 — Cart & Checkout

- [ ] Cart (add, update qty, remove, coupon)
- [ ] Checkout: address step
- [ ] Checkout: shipping method step
- [ ] Checkout: payment method step
- [ ] Checkout: review step
- [ ] Order creation
- [ ] COD order flow
- [ ] Online payment architecture (Razorpay/Stripe ready)
- [ ] Order confirmation page
- [ ] Test checkout end-to-end

---

## Phase 7 — Order Management

- [ ] Admin orders list with filters
- [ ] Admin order detail + status management
- [ ] Customer order list
- [ ] Customer order detail + tracking
- [ ] Shipment management (tracking number, courier)
- [ ] Return/exchange request flow (customer)
- [ ] Return/exchange management (admin)
- [ ] Refund architecture
- [ ] Test order lifecycle

---

## Phase 8 — Inventory

- [ ] Inventory dashboard (low stock alerts)
- [ ] Stock adjustment tool
- [ ] Inventory transaction history
- [ ] Low stock email alerts
- [ ] Test inventory operations with concurrency

---

## Phase 9 — Marketing

- [ ] Coupon CRUD (admin)
- [ ] Coupon validation (server-side)
- [ ] Newsletter subscription
- [ ] In-app notifications
- [ ] Email notification templates
- [ ] WhatsApp notification architecture

---

## Phase 10 — Analytics

- [ ] Revenue chart (daily/weekly/monthly)
- [ ] Orders chart
- [ ] Top products report
- [ ] Category performance
- [ ] Customer growth
- [ ] Export to CSV

---

## Phase 11 — Optimization

- [ ] Security audit (CSRF, XSS, SQL injection)
- [ ] Performance: image optimization
- [ ] Performance: query optimization (eliminate N+1)
- [ ] SEO: meta tags, schema markup, sitemap
- [ ] Accessibility: keyboard nav, ARIA, contrast
- [ ] Responsive testing (all breakpoints)
- [ ] Error handling review
- [ ] Code cleanup

---

## Phase 12 — Production

- [ ] Production .env configuration
- [ ] Database migration script
- [ ] Backup strategy documentation
- [ ] Final deployment verification
- [ ] Security checklist sign-off
