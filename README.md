# Kawish Iqbal — Full Stack Developer Portfolio

A responsive, premium white/navy portfolio website built with PHP 8+, MySQL, HTML, CSS and JavaScript. Includes a protected admin panel for managing projects, viewing contact messages, and editing basic site settings.

## Features
- Responsive modern portfolio with light/dark theme toggle
- Home, About, Skills, Projects, Services, Contact, and Privacy sections
- Project showcase with category filters and live/source links
- Contact form stored in MySQL
- Admin login with password hashing, session protection, CSRF tokens and prepared statements
- Admin dashboard: manage projects, view/delete messages, update site settings
- SEO meta tags, canonical-friendly URLs, `robots.txt`, `sitemap.xml` starter
- SQL schema and sample portfolio projects
- No third-party paid dependencies

## Requirements
- PHP 8.1+ (PDO MySQL extension enabled)
- MySQL 5.7+ or MariaDB
- Apache/cPanel or another PHP-capable host

> GitHub Pages does not execute PHP or connect to MySQL. Use PHP hosting/cPanel for this version. If you want a free static GitHub Pages version later, the admin/database features must be replaced with a separate backend service.

## Setup
1. Upload the project files to your PHP hosting `public_html` folder or a subfolder.
2. Create a MySQL database and database user in your hosting control panel.
3. Import `database/schema.sql` using phpMyAdmin.
4. Open `includes/config.php` and enter your database host, name, username and password.
5. Visit `https://your-domain.example/setup-admin.php` once to create your first admin account.
6. Log in at `/admin/login.php`.
7. **Immediately delete `setup-admin.php` after creating your admin account.**
8. Update project links, profile links, contact details, and site copy in the admin panel or `includes/site-data.php`.
9. Enable HTTPS in hosting settings before using the site publicly.

## Default content to customize
- Email: `kawishiqbal24@gmail.com`
- Phone / WhatsApp: `03470262608`
- Education: Government College of Technology (GCT), Rawalpindi
- Experience: 3+ years (as provided)
- Live projects: Quran Academy, Meeqan Travel & Tours, The Legal Choice Lawyer Portal

Only publish experience claims, testimonials, certificates, or client results that you can verify.

## Directory structure
```text
kawish-iqbal-portfolio/
├── admin/
├── assets/
│   ├── css/
│   ├── js/
│   └── images/
├── database/
├── includes/
├── index.php
├── contact-submit.php
├── setup-admin.php
├── robots.txt
└── sitemap.xml
```


## Current GitHub Pages version

The public GitHub Pages site is the static `index.html` version. It now includes:
- Home, About, Services, Projects, Skills, Work Process, Pricing package overview, genuine-review policy, FAQ and Contact sections. Pricing cards use custom quotes until Kawish confirms public package rates.
- Separate Resume, Case Studies, Blog and Privacy Policy pages.
- A print-friendly CV page (use the browser's Print → Save as PDF option).
- A live Supabase contact form that saves visitor enquiries (name, email, phone, WhatsApp, optional project, requested service, preferred contact method and message) to the private admin inbox.
- Responsive navigation, light/dark theme preference, social/contact links, SEO metadata, sitemap, robots file and a custom favicon.

### Important deployment notes
- GitHub Pages does not run PHP, MySQL, `contact-submit.php`, or the `admin/` dashboard. Those files are a separate PHP-hosted version and are not active on the public Pages site.
- The public contact form and floating Message form save enquiries to Supabase. Approved administrators can review and update enquiry status in `admin.html`.
- The shared responsive footer appears across public pages, the Admin Portal and the Client Portal. Social profile URLs are managed in the Admin Portal and appear as brand icons in the footer after they are saved.\n- The public portfolio does not publish invented client reviews, ratings, employment dates, certificates or measured project outcomes. Add those only after Kawish verifies them.
- The Resume page contains only currently available profile details. Add exact qualification, dates, employment history and certificates before using it as a formal job-application CV.
- The theme preference is stored locally in the visitor's browser; no analytics service is currently configured.

### Repository security note
The PHP/MySQL starter files are retained for a future PHP-hosted deployment, but GitHub Pages does not execute PHP. Do not place real database passwords, API keys, or other secrets in this public repository. The PHP source files are not a live admin system on GitHub Pages; robots.txt exclusions are crawler guidance only, not access control.
