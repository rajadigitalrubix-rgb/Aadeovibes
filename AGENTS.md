# AGENTS.md — Aadeo Vibes E-Commerce Platform

## MANDATORY READING FOR ALL AI AGENTS

If you are an AI agent (Antigravity, Claude, GPT, Gemini, or any other) working on this project,
you MUST read this file before making ANY changes.

---

## STEP 1 — READ THESE FILES FIRST

Before writing a single line of code, read the following files in order:

1. `AGENTS.md` (this file)
2. `.ai/AI_RULES.md`
3. `.ai/PROJECT_CONTEXT.md`
4. `.ai/PROJECT_STATUS.md`
5. `.ai/TASKS.md`
6. `.ai/ARCHITECTURE.md`
7. `.ai/DATABASE.md`

Then read the relevant module documentation from `.ai/MODULES.md`.

---

## STEP 2 — INSPECT EXISTING CODE

Before modifying any file:
- Read the existing file.
- Understand what it does.
- Never blindly overwrite working code.
- Never duplicate existing functionality.

---

## ABOUT THIS PROJECT

**Project Name:** Aadeo Vibes
**Type:** Production-grade clothing e-commerce platform
**Domain:** https://aadeo.digitalrubix.site/
**GitHub:** https://github.com/abhijeetpandeywork/aadeo-vibes-sites
**Tech Stack:** PHP 8.x / MySQL / HTML5 / CSS3 / Vanilla JavaScript

---

## CRITICAL RULES

### NEVER DO THESE

1. NEVER delete working features without explicit user approval.
2. NEVER rewrite the entire project unless explicitly instructed.
3. NEVER duplicate API endpoints, database tables, or PHP classes.
4. NEVER hardcode passwords, API keys, or secrets in source code.
5. NEVER trust frontend authorization — always enforce server-side.
6. NEVER trust payment status from the browser — verify server-side.
7. NEVER use SQL string concatenation with user input — use PDO prepared statements.
8. NEVER expose SQL errors, file paths, stack traces, or secrets to users.
9. NEVER commit `.env` to the repository.
10. NEVER modify production configuration without understanding its full impact.
11. NEVER create fake reviews, fake scarcity, or deceptive UX patterns.
12. NEVER add unnecessary dependencies.
13. NEVER change architecture without documenting it in `.ai/DECISIONS.md`.
14. NEVER touch the database `u406313474_aadeo` directly without reviewing the schema.
15. NEVER touch any other domain except `aadeo.digitalrubix.site`.

### ALWAYS DO THESE

1. ALWAYS inspect existing code before modifying it.
2. ALWAYS update `.ai/PROJECT_STATUS.md` after completing work.
3. ALWAYS update `.ai/CHANGELOG.md` after changes.
4. ALWAYS update `.ai/TASKS.md` with current progress.
5. ALWAYS write secure, validated, escaped code.
6. ALWAYS test happy path, invalid input, and edge cases.
7. ALWAYS consider mobile responsiveness.
8. ALWAYS consider accessibility.
9. ALWAYS document major architectural decisions in `.ai/DECISIONS.md`.
10. ALWAYS preserve existing, working functionality.

---

## ARCHITECTURE SUMMARY

```
Request → Router → Controller → Service → Repository → Database
```

- **public/** — Web root (only this folder is publicly accessible)
- **app/** — Application core (Controllers, Services, Repositories, Models, Middleware)
- **config/** — Configuration files
- **database/** — Migrations, seeds, schema documentation
- **routes/** — Route definitions
- **views/** — PHP template views
- **storage/** — Logs, cache, uploads (not publicly served)
- **.ai/** — AI project memory and documentation
- **docs/** — Human-readable documentation

---

## DATABASE

- **DB Name:** u406313474_aadeo
- **DB User:** u406313474_aadeo
- **Host:** localhost (on Hostinger server)
- **Connection:** PDO with prepared statements only
- **Schema documentation:** `.ai/DATABASE.md`

---

## DEPLOYMENT

- **Local → GitHub → Hostinger (auto-deploy via GitHub Actions)**
- **Live URL:** https://aadeo.digitalrubix.site/
- **Server:** 147.93.23.184, port 65002
- **Deploy target:** domains/aadeo.digitalrubix.site/public_html

---

## PROJECT STATUS

See `.ai/PROJECT_STATUS.md` for current phase and progress.

---

## CONTACT / OWNERSHIP

This project is owned by the Aadeo Vibes team.
AI agents are tools to assist — final decisions rest with the project owner.
