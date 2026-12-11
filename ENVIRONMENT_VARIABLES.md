# Environment variables

Set these values in the PHP hosting control panel or secret manager. Do not commit them.

| Variable | Purpose | Required |
|---|---|---|
| `SUPABASE_URL` | `https://qznevktcjksxjgahafro.supabase.co` | Supabase integration |
| `SUPABASE_PUBLISHABLE_KEY` | Existing project's publishable key | Supabase integration |
| `SITE_URL` | Exact production HTTPS base URL, no trailing slash | Auth reset redirect and canonical app URLs |
| `DB_HOST` | Legacy MySQL host | While legacy PHP/MySQL pages remain active |
| `DB_NAME` | Legacy MySQL database name | While legacy PHP/MySQL pages remain active |
| `DB_USER` | Legacy MySQL database user | While legacy PHP/MySQL pages remain active |
| `DB_PASS` | Legacy MySQL database password | While legacy PHP/MySQL pages remain active |
| `LEGACY_ADMIN_SETUP_TOKEN` | Temporary random token for the old MySQL admin setup script | Only during one-time legacy admin initialization |

Use the publishable key only in server-side API calls or public client configuration; RLS must remain enabled. Never place a service-role/secret key, SMTP password or payment gateway secret in source code. SMTP/provider secrets belong in Supabase Auth settings or a hosting secret manager.
