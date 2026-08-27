# Troubleshooting — Aadeo Vibes

## Common Issues

---

### ISSUE: GitHub Action fails — SCP permission denied

**Symptom:** Deploy workflow fails with "Permission denied" on SCP.

**Diagnosis:**
- Check GitHub Secrets: `HOSTINGER_HOST`, `HOSTINGER_USERNAME`, `HOSTINGER_PASSWORD`, `HOSTINGER_PORT`
- Verify credentials by testing: `ssh -p 65002 u406313474@147.93.23.184`

**Fix:**
- Update GitHub Secrets if password changed.
- Verify target directory exists on server.

---

### ISSUE: 404 on all PHP routes except index.php

**Symptom:** `/products` returns 404 but `/?page=products` might work.

**Diagnosis:**
- Apache mod_rewrite is not enabled, or `.htaccess` is not being read.

**Fix:**
- Ensure `AllowOverride All` in Apache config.
- Verify `.htaccess` is in the web root (`domains/aadeo.digitalrubix.site/public_html/`).
- On Hostinger, mod_rewrite is typically enabled.

---

### ISSUE: Database connection fails

**Symptom:** "Could not connect to database" or blank page.

**Diagnosis:**
- `.env` file missing or incorrect.
- DB credentials changed.

**Fix:**
- Copy `.env.example` to `.env` on the server.
- Set correct values:
  ```
  DB_HOST=localhost
  DB_NAME=u406313474_aadeo
  DB_USER=u406313474_aadeo
  DB_PASS=Aadeovibes1122334455
  ```

---

### ISSUE: File uploads not working

**Symptom:** Product images fail to upload.

**Diagnosis:**
- `public/uploads/` directory does not exist or is not writable.
- PHP `upload_max_filesize` too low.

**Fix:**
- Create `public/uploads/products/`, `public/uploads/reviews/`, `public/uploads/avatars/`
- Set permissions: `chmod 755 public/uploads/`
- Check `.htaccess` in uploads folder blocks PHP execution.

---

### ISSUE: Session not persisting

**Symptom:** User logged in, but gets logged out on next page.

**Diagnosis:**
- Session save path not writable.
- Cookie domain mismatch.
- `session.gc_maxlifetime` too low.

**Fix:**
- Check `session_save_path()` is writable.
- Verify cookie domain in `config/app.php` matches actual domain.

---

### ISSUE: CSRF token mismatch

**Symptom:** Forms return "Invalid CSRF token" error.

**Diagnosis:**
- Session expired between form load and submit.
- Multiple tabs with different sessions.

**Fix:**
- This is expected behavior when session expires.
- Ensure session lifetime is reasonable (2 hours default).
- Display clear error: "Your session expired. Please try again."

---

### ISSUE: Images not displaying after upload

**Symptom:** Product images uploaded but broken on frontend.

**Diagnosis:**
- URL path incorrect.
- File saved to wrong directory.

**Fix:**
- Verify upload path: `/public/uploads/products/`
- Verify URL generated: `https://aadeo.digitalrubix.site/uploads/products/filename.webp`

---

## Contacts

- Server: 147.93.23.184, Port 65002, User: u406313474
- Domain: https://aadeo.digitalrubix.site/
- Database: u406313474_aadeo (only this database)
- GitHub: https://github.com/abhijeetpandeywork/aadeo-vibes-sites
