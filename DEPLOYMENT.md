# Deployment

## Hosting
Deploy to PHP 8.1+ hosting with HTTPS. GitHub Pages is not a PHP runtime and cannot host the working application.

## Required environment
Configure all values from `ENVIRONMENT_VARIABLES.md` in the hosting control panel or secret manager. Never commit secrets.

## Supabase dashboard
1. Set the production Site URL and exact Auth redirect URLs.
2. Enable and test email confirmation and password reset.
3. Create the owner's Auth account and assign admin using the trusted SQL procedure in `SUPABASE_SETUP.md`.
4. Keep `client-files` private and verify its Storage policies.
5. Configure SMTP/provider secrets only in the dashboard or host secret manager.

## Pre-launch checks
- [ ] PHP version and required extensions available.
- [ ] Legacy MySQL connection works and existing portfolio/admin pages still load.
- [ ] Supabase publishable key and URL are set as environment variables.
- [ ] Client registration, verification, login, logout and password recovery tested.
- [ ] Owner admin role verified; public signup cannot become admin.
- [ ] Client A cannot read Client B's projects, invoices, messages or files.
- [ ] Client cannot change admin-controlled project status, progress, budgets or invoice values.
- [ ] Private file download links expire and cannot be reused after expiry.
- [ ] Public inquiry form validates input and stores inquiries.
- [ ] Admin project, invoice, payment, content and inquiry actions tested.
- [ ] Browser Print / Save as PDF works for invoices.
- [ ] Email templates and SMTP tested if enabled.
- [ ] Backup and restore process documented by the hosting/database provider.

Do not change DNS or replace `SITE_URL` until the owner confirms the production domain. The current repository does not assume a custom domain.
