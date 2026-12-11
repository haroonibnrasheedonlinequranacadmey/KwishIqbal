# Supabase setup

Use only the existing project `qznevktcjksxjgahafro` in `ap-south-1`. Do not create another project.

## Current backend
- Project status was verified as ACTIVE_HEALTHY.
- Existing core tables were preserved.
- Supporting CRM, invoice, revision, taxonomy and skills tables were added additively.
- All inspected public tables have RLS enabled.
- Existing Storage buckets are retained:
  - `portfolio-public`: public images, 5 MiB limit.
  - `client-files`: private documents, 20 MiB limit.
- Storage policies scope private objects to uploader/project ownership and allow explicitly shared deliverables to the matching project client.
- Public asset reads are public; writes require an admin role.

## Auth signup behavior
The `handle_new_user()` trigger creates a profile and assigns only the `client` role. It never grants admin based on user metadata. Separate restricted database triggers create in-app notifications for new inquiries, project requests, project messages and revision requests.

## First Supabase admin initialization
1. Deploy the PHP application and set `SUPABASE_URL` and `SUPABASE_PUBLISHABLE_KEY`.
2. Open `/client/register.php` and register the owner's account with the intended owner email.
3. Verify the email using the Supabase Auth email.
4. In Supabase Dashboard → SQL Editor, identify the verified owner's UUID:
   `select id, email from auth.users where lower(email)=lower('OWNER_EMAIL');`
5. Replace the email with the actual owner email and run this trusted admin-only statement using the UUID returned:
   `insert into public.user_roles(user_id,role) values ('OWNER_USER_UUID','admin') on conflict do nothing;`
6. Sign in at `/client/login.php`. Admin accounts are redirected to `/portal-admin/index.php`.
7. Confirm the owner can access the admin workspace and a normal client cannot.

Never expose a service-role or secret key to the browser or commit it to GitHub. Do not make the first public signup an admin.

## Auth dashboard actions
- Set the production Site URL.
- Add the exact production redirect URL for `/client/reset-password.php`.
- Configure and test email verification and password recovery templates.
- Configure SMTP or a verified email provider before relying on email delivery.

## Storage
- Keep `client-files` private.
- Client upload paths follow `{client_uuid}/{project_uuid}/{random_file_name}`.
- Admin deliverables may be uploaded to the same project path and are visible to the client only when `uploaded_files.is_client_visible=true`.
- Downloads are issued as short-lived signed URLs only after RLS-protected metadata lookup.
- Test client A/client B access before production uploads.

## Payment handling
The client portal records payment method and transaction reference as a pending record. The administrator verifies or rejects it. No online gateway is configured or represented as active.
