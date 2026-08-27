# AI Rules — Aadeo Vibes

## These rules govern how all AI agents must behave in this project.

---

## RULE 1 — ALWAYS READ BEFORE WRITING

Before modifying any file, read its full content.
Before adding a feature, check if it already exists.
Before creating a class, check if one already exists for that purpose.

---

## RULE 2 — PHASED DEVELOPMENT

This project follows a phased implementation plan.

```
Phase 0  — Project Foundation (documentation, structure, config)
Phase 1  — Design System (CSS variables, components, typography)
Phase 2  — Authentication (registration, login, sessions)
Phase 3  — Admin Foundation (layout, roles, permissions, settings)
Phase 4  — Catalog (categories, brands, products, variants)
Phase 5  — Customer Storefront (homepage, listing, product detail, search)
Phase 6  — Cart & Checkout (cart, coupons, address, payment architecture)
Phase 7  — Order Management (orders, status, shipping, returns)
Phase 8  — Inventory (stock, transactions, alerts)
Phase 9  — Marketing (promotions, newsletters, notifications)
Phase 10 — Analytics (reports, dashboards)
Phase 11 — Optimization (security, SEO, performance, accessibility)
Phase 12 — Production (deployment, backups, documentation)
```

Never skip phases.
Never implement Phase 6 before Phase 5 is stable.

---

## RULE 3 — DATABASE DISCIPLINE

- Use PDO with prepared statements exclusively.
- Never concatenate user input into SQL strings.
- Use transactions for multi-step database operations.
- Never allow negative inventory unless `allow_negative_stock` config is explicitly set.
- Never modify the database schema without documenting in `.ai/DATABASE.md`.
- The only database to use is `u406313474_aadeo`.

---

## RULE 4 — SECURITY IS NOT OPTIONAL

- Hash passwords with `password_hash()` (bcrypt).
- Validate and sanitize all inputs server-side.
- Escape all output with `htmlspecialchars()`.
- Implement CSRF tokens on all state-changing forms.
- Enforce authorization server-side — not just in the UI.
- Use `HttpOnly`, `Secure`, and `SameSite=Strict` cookies.
- Never expose internal errors to users.
- Never log sensitive data (passwords, card numbers).

---

## RULE 5 — CODE QUALITY

- Follow the architecture: Request → Router → Controller → Service → Repository → DB
- Do not put business logic in controllers.
- Do not put SQL in controllers or views.
- Do not put HTML in PHP logic files.
- Keep functions focused and small.
- Use meaningful variable names.
- Add comments for non-obvious logic.
- Avoid magic numbers — use named constants or config.

---

## RULE 6 — DOCUMENTATION OBLIGATION

After every significant change, update:

| What changed          | Update this file           |
|-----------------------|----------------------------|
| Architecture          | `.ai/ARCHITECTURE.md`      |
| Database schema       | `.ai/DATABASE.md`          |
| New module            | `.ai/MODULES.md`           |
| API endpoint          | `.ai/API_DOCUMENTATION.md` |
| Major decision        | `.ai/DECISIONS.md`         |
| Any change            | `.ai/CHANGELOG.md`         |
| Progress              | `.ai/PROJECT_STATUS.md`    |
| Remaining work        | `.ai/TASKS.md`             |

---

## RULE 7 — NEVER EXPOSE SECRETS

- Credentials live in `.env` only.
- `.env` is in `.gitignore` — never commit it.
- `.env.example` contains placeholder values only.
- Never echo, log, or display credentials, tokens, or hashes.

---

## RULE 8 — PRESERVE EXISTING FUNCTIONALITY

- Test that existing features still work after any modification.
- If you must refactor existing code, do it incrementally.
- If a refactor is risky, document the risk and ask for approval.

---

## RULE 9 — MOBILE FIRST MINDSET

- Every UI must work on screens as small as 320px.
- Test navigation, product cards, cart, and checkout on mobile viewports.
- Do not just shrink the desktop layout — design mobile intentionally.

---

## RULE 10 — REPORT AFTER EVERY SESSION

After completing work, always report:
- What was implemented.
- What was tested.
- What is next.
- Any issues or risks identified.
