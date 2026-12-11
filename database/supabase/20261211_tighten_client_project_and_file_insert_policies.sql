-- Additive policy hardening migration applied to the existing Supabase project.
-- Client project requests cannot set admin-controlled status or progress.
drop policy if exists client_projects_client_request on public.client_projects;
create policy client_projects_client_request on public.client_projects
for insert to authenticated
with check (client_id=(select auth.uid()) and status='requested' and progress=0);

-- A client may only register uploaded-file metadata against a project they own.
drop policy if exists files_owner_insert on public.uploaded_files;
create policy files_owner_insert on public.uploaded_files
for insert to authenticated
with check (owner_id=(select auth.uid()) and (project_id is null or exists (
  select 1 from public.client_projects p
  where p.id=project_id and p.client_id=(select auth.uid())
)));
