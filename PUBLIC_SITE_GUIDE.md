# Public Website Structure

The PHP public website now includes these routes:

- `index.php` — Home
- `about.php` — About
- `services.php` — Services
- `portfolio.php` — Portfolio
- `project.php?slug=...` — Project details
- `skills.php` — Skills and technologies
- `process.php` — How I work
- `pricing.php` — Pricing approach
- `testimonials.php` — Approved client feedback
- `blog.php` and `post.php?slug=...` — Blog
- `contact.php` — Project inquiry
- `faq.php` — Frequently asked questions

Legal routes: `privacy.php`, `terms.php`, `cookies.php`, and `refund-policy.php`.

## Hosting requirements

This is a PHP 8.2+ application. GitHub Pages does not execute PHP. Deploy the repository to PHP-capable hosting with HTTPS, PHP PDO/MySQL extensions where needed, and environment variables documented in `ENVIRONMENT_VARIABLES.md`. Configure `SITE_URL` to the final production URL; `sitemap.xml` is internally rewritten to `sitemap.php`.

## Images and portfolio content

The public pages use optimized remote Unsplash illustrations for section imagery. The contact form displays its success or validation feedback on the page from which it was submitted. Replace illustrative portfolio thumbnails with approved original screenshots before representing them as actual project captures. Published project and service records are managed in Supabase.

## Private areas

Admin and client areas require authentication. Configure the first administrator using the documented Supabase role setup. Never expose Supabase service-role credentials in browser code or commit secrets to this repository.
