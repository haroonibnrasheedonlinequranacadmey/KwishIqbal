# Environment variables

Set these in the PHP hosting control panel or secret manager. Do not commit them.

| Variable | Purpose | Required |
|---|---|---|
| SUPABASE_URL | Existing project API URL: https://qznevktcjksxjgahafro.supabase.co | Supabase integration |
| SUPABASE_PUBLISHABLE_KEY | Supabase publishable key; never use a service-role key here | Supabase integration |
| DB_HOST, DB_NAME, DB_USER, DB_PASS | Legacy MySQL PDO connection used by current PHP pages | Only while legacy MySQL pages remain active |

Never store a user's password, Supabase service-role key, SMTP password or payment gateway secret in source code. A publishable key alone does not bypass RLS. Authenticated requests must use the current user's access token.
