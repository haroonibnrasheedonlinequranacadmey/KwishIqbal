# Database setup and migrations

## Existing database
Project: `kwishiqbal-portfolio`  
Project ref: `qznevktcjksxjgahafro`  
Region: `ap-south-1`

The original core tables were inspected and retained. No duplicate core tables were created. Existing MySQL schema at `database/schema.sql` is for the legacy PHP/MySQL layer only; **never run it against PostgreSQL**.

## Applied additive Supabase migrations
1. `20261211143151_add_client_platform_support_tables`
2. `20261211143345_tighten_client_project_and_file_insert_policies`
3. `20261211144147_extend_crm_and_secure_storage`
4. `20261211144216_deduplicate_storage_policies`
5. `20261211144230_enable_admin_project_creation_and_storage_cleanup`
6. `20261211144311_allow_client_payment_submissions`
7. `20261211144321_limit_pending_payment_submissions`
8. `20261211144555_consolidate_project_insert_policy`
9. `20261211144624_add_portfolio_skills_and_content_metadata`
10. `20261211144831_profile_contact_and_auth_trigger`
11. `20261211144939_consolidate_rls_read_and_write_policies`
12. `20261211145021_consolidate_billing_and_project_rls`\n13. `20261211145322_notification_triggers`

SQL source files are under `database/supabase/`. All changes were additive or policy/index refinements; no tables or customer records were dropped.

## Supporting tables added
`service_categories`, `blog_categories`, `blog_tags`, `blog_post_tags`, `invoice_items`, `project_revisions`, `proposal_records`, `client_notes`, `contact_preferences`, `support_tickets`, `email_notification_logs`, and `portfolio_skills`.

Existing tables received only missing fields where needed:
- `inquiries`: service, budget, preferred contact, priority, private notes and conversion references.
- `uploaded_files`: `is_client_visible`.\n- Secure trigger functions notify admins about new inquiries, client project requests and revision requests, and notify project participants about new messages.
- `profiles`: email.
- `portfolio_projects`: featured flag.
- `blog_posts`: SEO title, meta description and category reference.

## Verification
- Existing public application tables were checked; RLS is enabled on all inspected public tables.
- Storage bucket access is controlled by `storage.objects` RLS policies.
- The Auth signup trigger creates a profile and assigns the default `client` role only.
- The trigger function is not executable by public API roles.
- Foreign keys, constraints, indexes, policies and migration history were read back.
- Latest Supabase advisor check returned **zero critical issues and zero warnings** at the time of verification.

Do not run destructive SQL or edit live policies outside reviewed migrations.
