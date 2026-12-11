-- Keep anonymous public reads separate from authenticated admin-wide policies.
drop policy if exists blog_public_read on public.blog_posts;
create policy blog_public_read on public.blog_posts for select to anon
using(status='published' and published_at<=now());
drop policy if exists inquiries_public_submit on public.inquiries;
create policy inquiries_public_submit on public.inquiries for insert to anon with check(true);
drop policy if exists invoices_client_read on public.invoices;
create policy invoices_client_read on public.invoices for select to authenticated
using(exists(select 1 from public.client_projects p where p.id=invoices.project_id and p.client_id=(select auth.uid())));
drop policy if exists payments_client_read on public.payments;
create policy payments_client_read on public.payments for select to authenticated
using(exists(select 1 from public.invoices i join public.client_projects p on p.id=i.project_id where i.id=payments.invoice_id and p.client_id=(select auth.uid())));
drop policy if exists portfolio_projects_public_read on public.portfolio_projects;
create policy portfolio_projects_public_read on public.portfolio_projects for select to anon using(is_published=true);
drop policy if exists milestones_project_read on public.project_milestones;
create policy milestones_project_read on public.project_milestones for select to authenticated
using(exists(select 1 from public.client_projects p where p.id=project_milestones.project_id and p.client_id=(select auth.uid())));
drop policy if exists tasks_project_read on public.project_tasks;
create policy tasks_project_read on public.project_tasks for select to authenticated
using(exists(select 1 from public.client_projects p where p.id=project_tasks.project_id and p.client_id=(select auth.uid())));
drop policy if exists services_public_read on public.services;
create policy services_public_read on public.services for select to anon using(is_published=true);
drop policy if exists settings_public_read on public.site_settings;
create policy settings_public_read on public.site_settings for select to anon using(is_public=true);
drop policy if exists testimonials_public_read on public.testimonials;
create policy testimonials_public_read on public.testimonials for select to anon using(is_published=true);
drop policy if exists portfolio_skills_public_read on public.portfolio_skills;
create policy portfolio_skills_public_read on public.portfolio_skills for select to anon using(is_published=true);

-- Replace the overlapping ALL policy with explicit admin writes; read access is handled by files_own_or_admin.
drop policy if exists files_admin_manage on public.uploaded_files;
drop policy if exists files_owner_insert on public.uploaded_files;
create policy files_owner_insert on public.uploaded_files for insert to authenticated
with check (
 exists(select 1 from public.user_roles r where r.user_id=(select auth.uid()) and r.role='admin')
 or (owner_id=(select auth.uid()) and (project_id is null or exists(
   select 1 from public.client_projects p where p.id=uploaded_files.project_id and p.client_id=(select auth.uid())
 )))
);
drop policy if exists files_admin_update on public.uploaded_files;
create policy files_admin_update on public.uploaded_files for update to authenticated
using(exists(select 1 from public.user_roles r where r.user_id=(select auth.uid()) and r.role='admin'))
with check(exists(select 1 from public.user_roles r where r.user_id=(select auth.uid()) and r.role='admin'));
drop policy if exists files_admin_delete on public.uploaded_files;
create policy files_admin_delete on public.uploaded_files for delete to authenticated
using(exists(select 1 from public.user_roles r where r.user_id=(select auth.uid()) and r.role='admin'));
