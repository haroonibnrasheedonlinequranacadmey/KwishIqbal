-- Invoices: one SELECT policy for clients and admins, separate admin writes.
drop policy if exists invoices_admin_all on public.invoices;
drop policy if exists invoices_client_read on public.invoices;
create policy invoices_read_client_or_admin on public.invoices for select to authenticated
using (
 exists(select 1 from public.user_roles r where r.user_id=(select auth.uid()) and r.role='admin')
 or exists(select 1 from public.client_projects p where p.id=invoices.project_id and p.client_id=(select auth.uid()))
);
create policy invoices_admin_insert on public.invoices for insert to authenticated
with check(exists(select 1 from public.user_roles r where r.user_id=(select auth.uid()) and r.role='admin'));
create policy invoices_admin_update on public.invoices for update to authenticated
using(exists(select 1 from public.user_roles r where r.user_id=(select auth.uid()) and r.role='admin'))
with check(exists(select 1 from public.user_roles r where r.user_id=(select auth.uid()) and r.role='admin'));
create policy invoices_admin_delete on public.invoices for delete to authenticated
using(exists(select 1 from public.user_roles r where r.user_id=(select auth.uid()) and r.role='admin'));

-- Payments: one SELECT policy and one combined INSERT policy; only admins may update/delete.
drop policy if exists payments_admin_all on public.payments;
drop policy if exists payments_client_read on public.payments;
drop policy if exists payments_client_submit on public.payments;
create policy payments_read_client_or_admin on public.payments for select to authenticated
using (
 exists(select 1 from public.user_roles r where r.user_id=(select auth.uid()) and r.role='admin')
 or exists(select 1 from public.invoices i join public.client_projects p on p.id=i.project_id where i.id=payments.invoice_id and p.client_id=(select auth.uid()))
);
create policy payments_insert_client_or_admin on public.payments for insert to authenticated
with check (
 exists(select 1 from public.user_roles r where r.user_id=(select auth.uid()) and r.role='admin')
 or (
  status='pending'
  and exists(select 1 from public.invoices i join public.client_projects p on p.id=i.project_id
    where i.id=payments.invoice_id and p.client_id=(select auth.uid())
      and i.status in ('unpaid','partially_paid')
      and payments.amount <= i.amount - coalesce((select sum(v.amount) from public.payments v
        where v.invoice_id=i.id and v.status in ('pending','verified')),0))
 )
);
create policy payments_admin_update on public.payments for update to authenticated
using(exists(select 1 from public.user_roles r where r.user_id=(select auth.uid()) and r.role='admin'))
with check(exists(select 1 from public.user_roles r where r.user_id=(select auth.uid()) and r.role='admin'));
create policy payments_admin_delete on public.payments for delete to authenticated
using(exists(select 1 from public.user_roles r where r.user_id=(select auth.uid()) and r.role='admin'));

-- Milestones: clients can read only their own project milestones; admins can manage.
drop policy if exists milestones_admin_all on public.project_milestones;
drop policy if exists milestones_project_read on public.project_milestones;
create policy milestones_read_client_or_admin on public.project_milestones for select to authenticated
using (
 exists(select 1 from public.user_roles r where r.user_id=(select auth.uid()) and r.role='admin')
 or exists(select 1 from public.client_projects p where p.id=project_milestones.project_id and p.client_id=(select auth.uid()))
);
create policy milestones_admin_insert on public.project_milestones for insert to authenticated
with check(exists(select 1 from public.user_roles r where r.user_id=(select auth.uid()) and r.role='admin'));
create policy milestones_admin_update on public.project_milestones for update to authenticated
using(exists(select 1 from public.user_roles r where r.user_id=(select auth.uid()) and r.role='admin'))
with check(exists(select 1 from public.user_roles r where r.user_id=(select auth.uid()) and r.role='admin'));
create policy milestones_admin_delete on public.project_milestones for delete to authenticated
using(exists(select 1 from public.user_roles r where r.user_id=(select auth.uid()) and r.role='admin'));

-- Tasks: clients can read only their own project tasks; admins can manage.
drop policy if exists tasks_admin_all on public.project_tasks;
drop policy if exists tasks_project_read on public.project_tasks;
create policy tasks_read_client_or_admin on public.project_tasks for select to authenticated
using (
 exists(select 1 from public.user_roles r where r.user_id=(select auth.uid()) and r.role='admin')
 or exists(select 1 from public.client_projects p where p.id=project_tasks.project_id and p.client_id=(select auth.uid()))
);
create policy tasks_admin_insert on public.project_tasks for insert to authenticated
with check(exists(select 1 from public.user_roles r where r.user_id=(select auth.uid()) and r.role='admin'));
create policy tasks_admin_update on public.project_tasks for update to authenticated
using(exists(select 1 from public.user_roles r where r.user_id=(select auth.uid()) and r.role='admin'))
with check(exists(select 1 from public.user_roles r where r.user_id=(select auth.uid()) and r.role='admin'));
create policy tasks_admin_delete on public.project_tasks for delete to authenticated
using(exists(select 1 from public.user_roles r where r.user_id=(select auth.uid()) and r.role='admin'));

drop index if exists public.idx_blog_posts_status_published;