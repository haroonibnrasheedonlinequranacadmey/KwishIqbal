# Kawish Iqbal — Full Stack Developer Portfolio & Client Platform

A PHP 8+ portfolio and client-management application for **Kawish Iqbal**. The original public site and legacy MySQL admin are preserved. The new client workspace and admin CRM use the existing Supabase project.

## Existing infrastructure (do not replace)
- GitHub repository: `haroonibnrasheedonlinequranacadmey/KwishIqbal`
- Supabase project ref: `qznevktcjksxjgahafro` (ap-south-1)
- Existing Supabase core tables and Storage buckets were retained.
- Existing PHP/MySQL project data and routes remain available as a compatibility layer.

## Implemented application areas
- Responsive public portfolio with Supabase-published projects, services, skills and genuine testimonials, while retaining existing legacy content as fallback.
- Public blog listing and SEO-aware article pages.
- Public inquiry form with server validation, honeypot and session rate limit; stores inquiries in Supabase when configured.
- Supabase Auth client registration, login, logout, email-verification flow and password recovery.
- Client dashboard, project requests, project tracking, milestones, tasks, revisions, project messages and profile.
- Private client file uploads and short-lived signed downloads with project ownership checks.
- Admin CRM for inquiries, client records, project approvals/status, milestones/tasks, messages, invoices and payment verification.
- Portfolio, services, skills, testimonials, blog and site-settings management.
- Printable invoices (browser Print / Save as PDF).
- In-app notification triggers for new inquiries, project requests, messages and revisions.\n- Supabase RLS and Storage policies, additive migrations and security documentation.

## Important architecture
- PHP pages require PHP-capable hosting. GitHub Pages cannot execute PHP.
- Existing public portfolio and legacy admin still use PDO/MySQL where configured.
- Supabase is the source for the new client portal and newly managed published portfolio content.
- The Supabase PHP helper uses only the publishable key plus the signed-in user's access token. It does not use a service-role key.
- The old MySQL admin login is separate from the Supabase admin workspace.

## Key routes
- Public site: `/index.php`
- Blog: `/blog.php`
- Client login/register: `/client/login.php`, `/client/register.php`
- Client workspace: `/client/index.php`
- Supabase admin workspace: `/portal-admin/index.php` (admin role required)
- Legacy MySQL admin: `/admin/login.php`

## Documentation
- `INSTALLATION.md`
- `DATABASE_SETUP.md`
- `SUPABASE_SETUP.md`
- `DEPLOYMENT.md`
- `SECURITY.md`
- `ENVIRONMENT_VARIABLES.md`

## Owner setup still required
1. Deploy to PHP 8.1+ hosting with HTTPS.
2. Set the environment variables listed in `ENVIRONMENT_VARIABLES.md`.
3. Set the exact production Site URL and redirect allow-list in Supabase Auth.
4. Configure email delivery in Supabase Auth for verification and password reset.
5. Register the owner's Supabase account, verify its email, then grant its UUID the admin role using the trusted SQL Editor procedure in `SUPABASE_SETUP.md`.
6. Test client A/client B data isolation and Storage access on the production host.

No client testimonials, CV, photo, domain, online payment gateway or SMTP provider is invented or assumed. Manual payment references are recorded for administrator verification; online payment processing is not enabled.
