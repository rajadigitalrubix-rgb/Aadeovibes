# Decisions — Aadeo Vibes
# Architectural Decision Log

---

## ADR-001: No Frontend Framework

**Date:** 2026-08-27
**Status:** Accepted
**Decided by:** Project owner

**Context:**
The project needs to run on standard PHP hosting without Node.js.
Must be maintainable by developers without React/Vue/Angular expertise.

**Decision:**
Use Vanilla JavaScript (ES2020+), HTML5, CSS3 only.
No React, Vue, Angular, or similar.

**Consequences:**
+ Works on any PHP hosting
+ No build step required
+ Easier to understand for PHP developers
- More verbose JavaScript for complex interactions
- Must implement data-binding manually

---

## ADR-002: PHP 8.x with MVC-style Architecture

**Date:** 2026-08-27
**Status:** Accepted

**Context:**
Need clean, maintainable PHP code that separates concerns.

**Decision:**
Use PHP 8.1+ with OOP, strict types, and MVC-style layering:
Request → Router → Controller → Service → Repository → Database

**Consequences:**
+ Clean separation of concerns
+ Testable code
+ Maintainable by future developers
- More files to manage
- Requires discipline to enforce layer boundaries

---

## ADR-003: PDO Prepared Statements Only

**Date:** 2026-08-27
**Status:** Accepted — MANDATORY

**Context:**
SQL injection is a critical security risk.

**Decision:**
All database queries must use PDO with prepared statements.
String concatenation of user input into SQL is prohibited.

**Consequences:**
+ Eliminates SQL injection risk
+ Consistent database interface

---

## ADR-004: Custom Design System (No Bootstrap)

**Date:** 2026-08-27
**Status:** Accepted

**Context:**
The brand needs a premium, unique visual identity.
Bootstrap templates look generic.

**Decision:**
Build a custom CSS design system using CSS variables, Grid, Flexbox.
Design palette: Deep navy/charcoal + warm gold accent.
Typography: Playfair Display (headings) + Inter (body).

**Consequences:**
+ Unique brand identity
+ Full control over design
+ Smaller CSS footprint
- Requires more design/CSS work upfront

---

## ADR-005: Payment Webhook Verification

**Date:** 2026-08-27
**Status:** Accepted — MANDATORY

**Context:**
Payment fraud is possible if browser-side payment data is trusted.

**Decision:**
Payment status is NEVER accepted from the browser.
All payment confirmation must come via gateway webhooks.
Webhook signatures must be verified server-side.

**Consequences:**
+ Eliminates payment fraud via browser manipulation
+ Secure payment flow

---

## ADR-006: Database — Only u406313474_aadeo

**Date:** 2026-08-27
**Status:** Accepted — MANDATORY

**Context:**
The Hostinger account may have multiple databases for different sites.

**Decision:**
This application will ONLY use database `u406313474_aadeo`.
No other database must be touched by this application.

**Consequences:**
+ Prevents accidental data corruption of other sites
