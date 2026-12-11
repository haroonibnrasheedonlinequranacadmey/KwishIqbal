# Kawish Iqbal — Full Stack Developer Portfolio

A responsive white/navy portfolio website built with PHP 8+, MySQL, HTML, CSS and JavaScript. Includes the existing protected admin panel for legacy portfolio management.

## Current features
- Responsive portfolio and project gallery
- Contact form and legacy MySQL inbox
- Existing PHP admin login, project management and settings
- SEO starter files
- Supabase PostgreSQL/Auth/Storage foundation for the client platform
- Server-side Supabase Data API helper (publishable key + user access token; RLS enforced)

## Important architecture note
The existing public website and legacy admin routes still use PDO/MySQL. The new client platform backend uses the existing Supabase project. The legacy admin login is not a Supabase admin session. Do not enable Supabase-backed portal routes until Supabase Auth session handling and role checks are wired end-to-end.

GitHub Pages cannot execute PHP. Use PHP-capable hosting with HTTPS.

## Documentation
- INSTALLATION.md — runtime and installation
- DATABASE_SETUP.md — MySQL vs Supabase schemas and applied migrations
- SUPABASE_SETUP.md — existing Supabase project configuration
- ENVIRONMENT_VARIABLES.md — hosting secrets
- SECURITY.md — RLS and security notes
- DEPLOYMENT.md — deployment procedure

## Supabase project
- Project ref: qznevktcjksxjgahafro
- Region: ap-south-1
- Existing core tables were preserved.
- Additive migration 20261211143151_add_client_platform_support_tables added eleven supporting tables.
- Additive migration 202612111432xx_tighten_client_project_and_file_insert_policies tightened client project creation and uploaded file metadata ownership checks.

## Legacy MySQL setup
1. Create a MySQL database and user on the PHP host.
2. Import database/schema.sql into MySQL only (not PostgreSQL).
3. Configure includes/config.php using secure host environment values before production use.
4. Use setup-admin.php only for the legacy MySQL admin and remove it from the server immediately after first setup.
5. Enable HTTPS.

## Verified profile content
The current site-data.php contains Kawish Iqbal's supplied profile, skills and contact details. Verify every claim, project attribution, technology, qualification and achievement with the owner before public promotion. No testimonials or client results should be invented.

## Repository layout
- admin/ — existing legacy PHP admin
- assets/ — frontend styles, scripts and images
- database/schema.sql — legacy MySQL schema
- database/supabase/ — Supabase migration source files
- includes/ — PHP config, site data and Supabase client helper
