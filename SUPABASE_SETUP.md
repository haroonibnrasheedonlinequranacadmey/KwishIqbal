# Supabase setup

Use only the existing project qznevktcjksxjgahafro in ap-south-1. Do not create a second project.

## Inspected state
- Project status: ACTIVE_HEALTHY (Postgres 17).
- Existing core portfolio/client tables are present and have RLS enabled.
- Existing Storage buckets: portfolio-public (public image assets, 5 MiB limit) and client-files (private documents, 20 MiB limit).
- Eleven supporting tables and their owner/admin policies were added by the additive migration.
- The existing new-user trigger assigns the client role by default. It does not grant admin based on user-editable metadata.

## Required dashboard actions
1. Configure Auth Site URL and exact production redirect URLs.
2. Configure and test email verification and password reset templates.
3. Create the first admin only through a trusted dashboard/server-side process that inserts the appropriate public.user_roles row. Never expose service-role credentials to the browser.
4. Review Storage object policies before enabling client uploads. Private bucket access must validate ownership of the associated project/file path.
5. Configure SMTP/provider secrets in Supabase or hosting secret storage when ready.

The PHP Data API helper in includes/supabase-client.php uses a publishable key plus a user access token, and relies on RLS. It intentionally does not support service-role access.
