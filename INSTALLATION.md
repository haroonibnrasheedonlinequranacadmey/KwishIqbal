# Installation

## Architecture
The existing public site is PHP 8+ and currently uses PDO/MySQL for its legacy portfolio, contact inbox and admin login. Supabase is the PostgreSQL/Auth/Storage backend for the new client platform. These systems are not silently mixed. Deploy on PHP-capable hosting; GitHub Pages cannot execute PHP.

## Requirements
- PHP 8.1+ (8.2 recommended)
- PHP cURL, OpenSSL and mbstring
- PDO MySQL only while retaining the legacy PHP pages
- HTTPS-enabled PHP hosting
- Access to the existing Supabase project

## Safe setup
1. Keep the current production files and database backup.
2. Configure legacy MySQL settings for existing pages.
3. Set Supabase variables listed in ENVIRONMENT_VARIABLES.md.
4. Configure Supabase Auth redirect URLs and email templates.
5. Never commit .env, database passwords, access tokens, or secret/service-role keys.
6. Follow SUPABASE_SETUP.md and SECURITY.md before enabling new portal routes.
