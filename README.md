# MyCompany Demo Site v2 — Simple Flat Structure

This version fixes the deployment problem from before: **no special
document root needed.** Just upload everything as-is into your web root
(`public_html/` or `public_html/yoursubdomain/`) and it works.

## What you get

- Clean URLs, no `.php` visible anywhere:
  `/`, `/about`, `/service/custom-software`, `/service/web-development`, `/contact`
- One shared `includes/header.php` and `includes/footer.php` — written once,
  included on every page (the classic PHP-include pattern you originally wanted)
- Per-page `<title>` and meta description — each page just sets two variables
  before including the header
- One `assets/` folder for all CSS/JS/images, exactly like Laravel's `public/`
  — referenced the same way (`/assets/css/style.css`) from every page,
  no matter how deep the URL is (tested from `/service/custom-software` too)
- Visiting the old `.php` URL directly (e.g. `/about.php`) automatically
  301-redirects to the clean URL (`/about`) — good for SEO, avoids duplicate
  content penalties
- Custom 404 page

## Folder structure

```
tbkfedration-test/  (or whatever your web root is)
├── .htaccess              <- strips .php from URLs, sets custom 404
├── index.php               <- homepage (/)
├── about.php                (/about)
├── services.php              (/services)
├── contact.php                (/contact)
├── 404.php
├── service/
│   ├── custom-software.php   (/service/custom-software)
│   └── web-development.php   (/service/web-development)
├── includes/
│   ├── config.php          <- tiny helper, nothing to configure
│   ├── header.php          <- shared header, written once
│   └── footer.php          <- shared footer, written once
└── assets/
    ├── css/style.css
    ├── js/main.js
    └── images/
```

## Deploying

Just upload the **entire contents of this folder** directly into your
web root (the same folder you uploaded `app/` and `public/` into last
time — `public_html/tbkfedration-test/`, or your domain's `public_html/`
directly). No document root changes, no special hosting config. That's
the whole point of this version.

## Adding a new page

1. Create a new `.php` file, e.g. `pricing.php`:
   ```php
   <?php
   $title       = 'Pricing | MyCompany';
   $description = 'See our pricing plans.';
   require __DIR__ . '/includes/header.php';
   ?>

   <section class="page-header">
     <h1>Pricing</h1>
   </section>
   <section class="content">
     <p>Your content here.</p>
   </section>

   <?php require __DIR__ . '/includes/footer.php'; ?>
   ```
2. Visit `/pricing` — the `.htaccess` rule automatically strips the `.php`.

For a nested URL like `/service/seo`, just create the file inside the
`service/` folder as `service/seo.php` and adjust the two `require`
paths to `../includes/header.php` / `../includes/footer.php` (see
`service/custom-software.php` for the exact pattern).

## What was tested

Tested end-to-end on real Apache with `.htaccess` (same engine as
shared hosting), deployed exactly as it would sit in `public_html/`:

- All 6 clean-URL routes return HTTP 200
- Unknown routes return HTTP 404 with the custom 404 page
- `<title>`/meta description change correctly per page
- CSS/JS load correctly from both top-level and nested (`/service/...`) pages
- `/about.php` correctly 301-redirects to `/about`
