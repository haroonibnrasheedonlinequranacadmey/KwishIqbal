# Database setup

## Existing MySQL layer
database/schema.sql is the legacy MySQL schema used by the current PHP portfolio. Do not run it against PostgreSQL.

## Existing Supabase project
Project: kwishiqbal-portfolio
Project ref: qznevktcjksxjgahafro
Region: ap-south-1

Core tables were inspected before changes: profiles, user_roles, portfolio_projects, services, testimonials, blog_posts, inquiries, client_projects, project_milestones, project_tasks, project_messages, invoices, payments, notifications, uploaded_files, site_settings and activity_logs. These were not recreated.

## Additive extensions applied
- Migration 20261211143151_add_client_platform_support_tables added service_categories, blog_categories, blog_tags, blog_post_tags, invoice_items, project_revisions, proposal_records, client_notes, contact_preferences, support_tickets and email_notification_logs.
- Migration 20261211143345_tighten_client_project_and_file_insert_policies restricts client-created projects to requested status and zero progress, and verifies uploaded-file metadata references only a project owned by that client.

Both migrations are recorded in the existing Supabase project. SQL source files are in database/supabase/.

## Verification
All 11 new supporting tables exist and have RLS enabled. Their foreign keys, check constraints and indexes were verified. The two tightened policies were read back and verified. Supabase's critical-issue query returned no critical findings. The advisor still reports 12 pre-existing multiple-permissive-policy performance warnings; see SECURITY.md.

Do not run destructive SQL against production without an explicitly reviewed backup and authorization.
