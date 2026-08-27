# Aadeo Vibes — Production Clothing E-Commerce Platform

## Overview

**Aadeo Vibes** is a production-grade clothing e-commerce platform built with:
- **Backend:** PHP 8.x (OOP, MVC-style)
- **Database:** MySQL
- **Frontend:** HTML5, CSS3, Vanilla JavaScript
- **Deployment:** GitHub Actions → Hostinger (auto-deploy)
- **Live URL:** https://aadeo.digitalrubix.site/

---

## For AI Agents

**READ AGENTS.md FIRST before making any changes.**

---

## Project Structure

```
aadeo-vibes-sites/
├── public/          ← Web root
├── app/             ← PHP application core
├── config/          ← Configuration
├── database/        ← Schema and migrations
├── routes/          ← Route definitions
├── views/           ← PHP templates
├── storage/         ← Logs, cache (gitignored)
├── .ai/             ← AI project memory
├── docs/            ← Documentation
├── AGENTS.md        ← AI agent instructions
├── .env.example     ← Environment template
└── .gitignore
```

---

## Local Setup

1. Clone the repository
2. Copy `.env.example` to `.env` and fill in your values
3. Import `database/schema/schema.sql` into your local MySQL
4. Point your web server root to `public/`
5. Ensure `mod_rewrite` is enabled (Apache) or configure Nginx accordingly

---

## Deployment

Push to `main` branch → GitHub Actions automatically deploys to Hostinger.

---

## Documentation

All documentation is in the `.ai/` directory.
Start with `.ai/PROJECT_CONTEXT.md` for a full overview.

---

## License

Private — All rights reserved. Aadeo Vibes Team.
