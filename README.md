# Personal Website (PHP)

Simple PHP portfolio website focused on cybersecurity writeups, achievements, and projects.

## Run Locally (No Apache)

From this directory:

```bash
php -S 127.0.0.1:8081 router.php
```

Then open:

- http://127.0.0.1:8081/

## Project Structure

- `router.php` (central route handling for clean URLs)
- `pages/` (public page controllers)
  - `home.php`, `writeups.php`, `achievements.php`, `projects.php`, `about.php`, `competitions-diplomas.php`
- `app/core/bootstrap.php` (shared helpers)
- `app/data/site-data.php` (edit personal content here)
- `app/views/layout-start.php` and `app/views/layout-end.php` (shared layout)
- `assets/` (css, js, images, icons, diplomas)

## Notes

- Age was updated to `17` in `info.txt`.
- Replace placeholder contact values in `app/data/site-data.php`.
- Profile picture is loaded from `assets/images/profile-picture.png`.
- Apache clean routes are configured in `.htaccess` (e.g. `/about`, `/achievements`, `/writeups/<slug>`).
- Project articles are available at `/projects/<slug>` (title links open internal project pages).
