# Deployment

1. Deploy this PHP application to a PHP 8.1+ host with HTTPS. GitHub Pages cannot execute PHP.
2. Configure legacy MySQL if the existing PHP pages are retained.
3. Set SUPABASE_URL and SUPABASE_PUBLISHABLE_KEY as server environment variables.
4. Set Supabase Auth production Site URL and redirect allow-list.
5. Configure SMTP/provider secrets outside Git.
6. Confirm the host serves .htaccess rules and denies access to private config files.
7. Run PHP syntax smoke tests, then verify Supabase Auth/RLS using separate admin and client accounts.
8. Test private Storage access with two different client accounts before enabling uploads.

Do not change production DNS or replace the live domain until the owner confirms the domain and hosting target.
