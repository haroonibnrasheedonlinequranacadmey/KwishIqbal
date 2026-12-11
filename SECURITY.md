# Security baseline

- RLS is enabled on inspected public application tables and all 11 new supporting tables.
- New admin policies consult public.user_roles and require role = admin. User-editable metadata is not used for authorization.
- New client-owned rows are scoped to auth.uid() and project ownership.
- Client notes and email delivery logs are admin-only.
- Proposal records and invoice line items are readable by the owning client and admins; writes are admin-only.
- Public taxonomy reads expose intended category/tag metadata; writes are admin-only.
- Never place a service-role/secret key in frontend code, GitHub, or public config.
- Use HTTPS, secure HttpOnly/SameSite cookies, CSRF protection, prepared SQL statements, output escaping, upload MIME/size validation and rate limits.
- Keep private files in client-files and issue short-lived signed URLs only after ownership checks.
- The existing PHP admin area remains a separate legacy MySQL login until Supabase-backed admin authentication is fully integrated and tested. Do not treat that legacy login as a Supabase administrator.

## Outstanding review
Supabase advisors currently report 12 multiple-permissive-policy performance warnings on pre-existing policies for blog_posts, inquiries, invoices, payments, portfolio_projects, project_milestones, project_tasks, services, site_settings, testimonials and uploaded_files. These were not blindly rewritten because their access behavior needs review before consolidation. Storage object policies also need a separate end-to-end review before enabling uploads.
