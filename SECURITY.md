# Security baseline

## Authentication and authorization
- Supabase Auth handles client accounts.
- New signups receive only the `client` role through a trusted database trigger.
- Admin access is checked against `public.user_roles`; editable user metadata is never used to grant admin.
- The first admin must be assigned through the trusted dashboard/SQL procedure.
- Supabase access tokens are held in PHP server sessions with HttpOnly, SameSite cookies; refresh tokens are rotated through Auth.
- CSRF tokens protect state-changing PHP forms.

## Database
- RLS is enabled on all inspected public application tables.
- Public visitors can read only published portfolio content and submit inquiries; they cannot read inquiries.
- Clients can read only their own projects, messages, invoices, payments, notifications and project data.
- Clients can create project requests only with their own user ID, requested status and zero progress.
- Client payment submissions remain pending and are bounded by the unpaid invoice balance.
- Only admins can change invoice/payment status or project budgets and status.
- Admin policies use `user_roles`, not user-editable metadata.
- The Auth signup and notification trigger functions are not executable by anon/authenticated API roles; they run only through their database triggers.

## Storage
- `client-files` is private.
- Object policies check user/project ownership.
- Admin-uploaded deliverables are readable by the correct client only when metadata is explicitly marked client-visible.
- Signed URLs are short-lived and created only after an RLS-protected file lookup.
- `portfolio-public` reads are public; writes require admin authorization.

## PHP and hosting
- Prepared statements, output escaping, CSRF checks, secure session cookie flags and form validation are used.
- Public inquiry form includes a honeypot and a basic session rate limit. A CAPTCHA/WAF provider is not configured.
- File uploads validate MIME type and size; allowed types are JPG, PNG, WebP, PDF, TXT and ZIP.
- `.htaccess` denies direct access to application internals and database migration sources.
- The legacy MySQL setup script requires a one-time server-side token and must be removed after use.
- Never expose a service-role/secret key, database password, SMTP password or payment gateway secret in GitHub or browser code.

## Advisor review
The latest Supabase advisor run after policy consolidation reported zero critical issues and zero warnings. Re-run advisors after future schema or policy changes.

## External services not configured
No SMTP provider, CAPTCHA provider or online payment gateway is configured. Payment references are manually reviewed by an administrator.
