-- Admins may create projects when converting qualified inquiries or preparing proposals.
drop policy if exists client_projects_admin_insert on public.client_projects;
create policy client_projects_admin_insert on public.client_projects
for insert to authenticated
with check (exists(select 1 from public.user_roles r where r.user_id=(select auth.uid()) and r.role='admin'));
-- Admin project records remain governed by the existing admin-only update policy and client/admin read policy.
drop policy if exists client_files_read_own_folder_or_admin on storage.objects;
drop policy if exists client_files_upload_own_folder on storage.objects;
drop policy if exists client_files_admin_manage on storage.objects;
drop policy if exists admin_manage_public_bucket on storage.objects;
drop policy if exists admin_upload_public_bucket on storage.objects;
drop policy if exists public_bucket_read on storage.objects;