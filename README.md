# CIVITI — Code & Security Review

Overall, **CIVITI** is a remarkably well-structured, clean, and security-conscious native PHP application. For a university web programming project (*Proyek UAS*), it exceeds expectations in terms of code organization, modern UI/UX patterns, and defense-in-depth practices.

---

## 1. Security Strengths (What You Did Great)

* **SQL Injection Protection:** Consistent use of PDO with prepared statements and `PDO::ATTR_EMULATE_PREPARES => false` across the entire application.
* **Authentication & Session Security:**
  * Passwords are properly hashed using `password_hash()` and verified with `password_verify()`.
  * `session_regenerate_id(true)` is called on login to prevent session fixation.
  * Session cookies are hardened with `httponly => true` and `samesite => 'Lax'`.
* **CSRF Protection:** All state-changing `POST` actions (including likes, deletes, profile updates, and admin actions) validate a cryptographically secure CSRF token using `hash_equals()`.
* **XSS Mitigation:** User-generated content is consistently escaped via the `e()` helper (`htmlspecialchars` with `ENT_QUOTES`).
* **File Upload Hardening:**
  * Validates MIME types server-side using `finfo(FILEINFO_MIME_TYPE)` rather than trusting file extensions or `$_FILES['type']`.
  * Enforces file size limits and renames uploaded files with `bin2hex(random_bytes(...))`.
  * Uses `basename()` during deletion and serving to prevent directory traversal attacks.
  * **Private Certificates:** Serving certificates through `actions/certificate-view.php` with ownership/admin checks is an excellent pattern for protecting sensitive student documents.

---

## 2. Bugs & Security Gaps to Fix

### A. Unverified Accounts Can Still Log In? (Edge Case in `actions/login-process.php`)
In `actions/login-process.php`, you check:
```php
$status_verif = $user['status_verifikasi'] ?? 'disetujui';
```
While the database schema defaults to `'menunggu'`, falling back to `'disetujui'` in PHP is a **fail-open** pattern. It is safer to fail closed (`?? 'menunggu'`).

### B. Session Avatar Bug on Login
In `actions/login-process.php`, you set `$_SESSION['foto'] = $user['foto'] ?? null;`, but the `SELECT` query right above it **does not select the `foto` column**:
```sql
SELECT id, nama, username, nim, email, role, password, aktif, status_verifikasi 
FROM users ...
```
As a result, a user's profile picture won't appear in the navbar immediately after logging in until they edit and save their profile. **Fix:** Add `foto` to the `SELECT` list in `actions/login-process.php`.

### C. Incomplete File Cleanup on Account Deletion
When a user deletes their own account (`actions/account-delete.php`) or an admin deletes a user (`admin/users.php`), the code deletes their **project images**, but forgets to delete:
1. Their **profile photo** (`hapus_foto_profil()`).
2. Their **certificate files** (`hapus_sertifikat()`).

Because `ON DELETE CASCADE` only removes the database rows, those physical files will remain orphaned on the server disk.

### D. Missing `uploads/` Direct Access Protection
While `actions/certificate-view.php` restricts access to certificates, if a user guesses the random filename of a PDF in `/civiti/uploads/certificates/cert_xxx.pdf`, Apache will serve it directly unless blocked.
* **Fix:** Add a `.htaccess` file inside `uploads/certificates/` containing:
  ```apache
  Require all denied
  ```
* Also consider disabling script execution in `uploads/` via `.htaccess` (`php_flag engine off`).

### E. Missing Login Redirect on `project-like.php` Fallback
In `assets/js/main.js`, if a non-logged-in user tries to like a project, `actions/project-like.php` returns JSON with `pesan`. The JS checks for `"masuk"` in the message and redirects to `/login.php`. However, `dashboard.php` and `profile.php` also contain inline JS that doesn't conflict, so this works—just keep in mind that checking `res.status === 401` is cleaner and less brittle than string-matching Indonesian text.

---

## 3. Code Quality & Performance Improvements

1. **N+1 Query Problem in Listings (`index.php`, `explore.php`, `profile.php`)**
   In your `foreach ($karya as $k)` loops, you call `hitung_like_proyek($k['id'])` and `user_sudah_like($k['id'], ...)` for every single card. On `explore.php` with 50 projects, that fires **100+ extra SQL queries**.
   * **Fix:** Calculate `jml_like` (and optionally `sudah_like`) directly in the main `SELECT` query using a subquery or `LEFT JOIN`, just like you already did in `my-projects.php`!

2. **Code Duplication in `assets/css/`**
   You have `assets/css/style.backup.css` committed to the repo. Consider removing backup files before submitting or pushing to production.

3. **Open Redirect Potential in `actions/project-like.php`**
   For non-AJAX requests, `project-like.php` redirects to `$_SERVER['HTTP_REFERER']`. If someone crafts a malicious `Referer` header, it could trigger an open redirect. Validate that the referer starts with your site's origin/path, or simply redirect back to `project-detail.php?id={$project_id}`.

4. **Inline `<script>` Blocks**
   `dashboard.php` and `profile.php` have small inline `<script>` tags for copying links. Moving these into `assets/js/main.js` (using a shared `data-copy` attribute or class) keeps the HTML cleaner and makes it easier to adopt a strict Content Security Policy (CSP) later.
