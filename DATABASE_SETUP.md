# Database setup

## Existing MySQL layer
database/schema.sql is the legacy MySQL schema used by the current PHP portfolio. Do not run it against PostgreSQL.

## Existing Supabase project
Project: kwishiqbal-portfolio
Project ref: qznevktcjksxjgahafro
Region: ap-south-1

Core tables were inspected before changes: profiles, user_roles, portfolio_projects, services, testimonials, blog_posts, inquiries, client_projects, project_milestones, project_tasks, project_messages, invoices, payments, notifications, uploaded_files, site_settings and activity_logs. These were not recreated.

## Additive extension applied
Migration 20261211143151_add_client_platform_support_tables added service_categories, blog_categories, blog_tags, blog_post_tags, invoice_items, project_revisions, proposal_records, client_notes, contact_preferences, support_tickets and email_notification_logs. Foreign keys, validation checks, indexes and RLS policies were added. Existing records were not deleted or rewritten.

Migration source: database/supabase/20261211_add_client_platform_support_tables.sql

## Verification
After each migration, verify table existence, RLS state, policies, indexes and constraints. Review Supabase project issues/advisors. Do not run destructive SQL against production without an explicitly reviewed backup and authorization.
