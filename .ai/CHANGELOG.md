# Changelog — Aadeo Vibes

All notable changes to this project are documented here.

Format: [Date] — [Phase] — [Description]

---

## 2026-08-27 — Phase 0 — Project Foundation

### Added
- Git repository initialized
- GitHub Actions CI/CD pipeline (auto-deploy to Hostinger on push to main)
- AGENTS.md — AI agent instructions
- .ai/ documentation system (13 files)
- Complete project folder structure scaffolded
- .env.example — environment variable template
- .gitignore — proper PHP project gitignore
- README.md — project overview
- database/schema/schema.sql — full relational schema (26 tables)
- .htaccess — security headers and URL rewriting
- public/index.php — single entry point
- config/bootstrap.php — application bootstrap
- config/app.php — application configuration
- config/database.php — database configuration
- config/constants.php — application constants
- app/Core/Router.php — URL router
- app/Core/Database.php — PDO singleton
- app/Core/BaseController.php — base controller
- public/assets/css/design-system.css — complete CSS design tokens

### Architecture
- MVC-style: Request → Router → Controller → Service → Repository → DB
- Security: CSRF, XSS, SQLi, prepared statements
- Deployment: GitHub Actions → SCP → Hostinger

---

<!-- Future entries will be added here as development progresses -->
