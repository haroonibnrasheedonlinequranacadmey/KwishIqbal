drop policy if exists client_projects_client_request on public.client_projects;
drop policy if exists client_projects_admin_insert on public.client_projects;
create policy client_projects_insert on public.client_projects
for insert to authenticated
with check (
  (client_id=(select auth.uid()) and status='requested' and progress=0)
  or exists(select 1 from public.user_roles r where r.user_id=(select auth.uid()) and r.role='admin')
);