-- Additive hardening for the existing client platform. No tables or records are dropped.
alter table public.inquiries
  add column if not exists service_required text,
  add column if not exists budget_range text,
  add column if not exists preferred_contact text,
  add column if not exists priority text not null default 'normal',
  add column if not exists admin_notes text,
  add column if not exists converted_client_id uuid references auth.users(id) on delete set null,
  add column if not exists converted_project_id uuid references public.client_projects(id) on delete set null;
do $$ begin
  if not exists (select 1 from pg_constraint where conname='inquiries_priority_check') then
    alter table public.inquiries add constraint inquiries_priority_check check (priority in ('low','normal','high','urgent'));
  end if;
  if not exists (select 1 from pg_constraint where conname='inquiries_preferred_contact_check') then
    alter table public.inquiries add constraint inquiries_preferred_contact_check check (preferred_contact is null or preferred_contact in ('email','phone','whatsapp','portal'));
  end if;
end $$;
alter table public.uploaded_files add column if not exists is_client_visible boolean not null default false;
create index if not exists inquiries_status_priority_created_idx on public.inquiries(status,priority,created_at desc);
create index if not exists uploaded_files_project_visibility_idx on public.uploaded_files(project_id,is_client_visible);
drop policy if exists files_own_or_admin on public.uploaded_files;
create policy files_own_or_admin on public.uploaded_files for select to authenticated using (
 owner_id=(select auth.uid()) or exists(select 1 from public.user_roles r where r.user_id=(select auth.uid()) and r.role='admin')
 or (is_client_visible=true and project_id is not null and exists(select 1 from public.client_projects p where p.id=uploaded_files.project_id and p.client_id=(select auth.uid())))
);
drop policy if exists client_files_select_own_or_shared on storage.objects;
create policy client_files_select_own_or_shared on storage.objects for select to authenticated using (
 bucket_id='client-files' and (exists(select 1 from public.user_roles r where r.user_id=(select auth.uid()) and r.role='admin')
 or (storage.foldername(name))[1]=(select auth.uid())::text
 or exists(select 1 from public.uploaded_files f join public.client_projects p on p.id=f.project_id where f.bucket_id='client-files' and f.object_path=name and f.is_client_visible=true and p.client_id=(select auth.uid())))
);
drop policy if exists client_files_insert_own_or_admin on storage.objects;
create policy client_files_insert_own_or_admin on storage.objects for insert to authenticated with check (
 bucket_id='client-files' and (exists(select 1 from public.user_roles r where r.user_id=(select auth.uid()) and r.role='admin')
 or ((storage.foldername(name))[1]=(select auth.uid())::text and (coalesce((storage.foldername(name))[2],'')='' or exists(select 1 from public.client_projects p where p.id::text=(storage.foldername(name))[2] and p.client_id=(select auth.uid())))))
);
drop policy if exists client_files_update_own_or_admin on storage.objects;
create policy client_files_update_own_or_admin on storage.objects for update to authenticated using (
 bucket_id='client-files' and (exists(select 1 from public.user_roles r where r.user_id=(select auth.uid()) and r.role='admin') or (storage.foldername(name))[1]=(select auth.uid())::text)
) with check (bucket_id='client-files' and (exists(select 1 from public.user_roles r where r.user_id=(select auth.uid()) and r.role='admin') or (storage.foldername(name))[1]=(select auth.uid())::text));
drop policy if exists client_files_delete_own_or_admin on storage.objects;
create policy client_files_delete_own_or_admin on storage.objects for delete to authenticated using (
 bucket_id='client-files' and (exists(select 1 from public.user_roles r where r.user_id=(select auth.uid()) and r.role='admin') or (storage.foldername(name))[1]=(select auth.uid())::text)
);
drop policy if exists portfolio_assets_public_read on storage.objects;
create policy portfolio_assets_public_read on storage.objects for select to anon,authenticated using(bucket_id='portfolio-public');
drop policy if exists portfolio_assets_admin_insert on storage.objects;
create policy portfolio_assets_admin_insert on storage.objects for insert to authenticated with check(bucket_id='portfolio-public' and exists(select 1 from public.user_roles r where r.user_id=(select auth.uid()) and r.role='admin'));
drop policy if exists portfolio_assets_admin_update on storage.objects;
create policy portfolio_assets_admin_update on storage.objects for update to authenticated using(bucket_id='portfolio-public' and exists(select 1 from public.user_roles r where r.user_id=(select auth.uid()) and r.role='admin')) with check(bucket_id='portfolio-public' and exists(select 1 from public.user_roles r where r.user_id=(select auth.uid()) and r.role='admin'));
drop policy if exists portfolio_assets_admin_delete on storage.objects;
create policy portfolio_assets_admin_delete on storage.objects for delete to authenticated using(bucket_id='portfolio-public' and exists(select 1 from public.user_roles r where r.user_id=(select auth.uid()) and r.role='admin'));
revoke all on function public.handle_new_user() from public, anon, authenticated;
