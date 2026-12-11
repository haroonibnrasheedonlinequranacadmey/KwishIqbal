# Installation

## Runtime
- PHP 8.1+ (8.2 recommended)
- PHP extensions: cURL, PDO MySQL, OpenSSL, mbstring, fileinfo
- MySQL database for the preserved legacy portfolio/admin layer
- HTTPS-enabled PHP hosting
- Access to the existing Supabase project

## Install
1. Download or clone the repository.
2. Deploy it to a PHP-capable host. GitHub Pages cannot run PHP.
3. Create/configure the legacy MySQL database and import `database/schema.sql` into MySQL only.
4. Set the environment variables in `ENVIRONMENT_VARIABLES.md`.
5. Configure Supabase Auth Site URL and redirect allow-list.
6. Follow `SUPABASE_SETUP.md` to create the first trusted admin role.
7. Configure email provider settings if email verification and password recovery are to be used.
8. Verify the `.htaccess` rules are supported by the hosting server.
9. Run the PHP syntax workflow and the manual smoke tests in `DEPLOYMENT.md`.

The PHP app keeps the original MySQL compatibility layer. Supabase is used for the new client portal and managed public content. Do not silently migrate or drop the legacy MySQL tables.
