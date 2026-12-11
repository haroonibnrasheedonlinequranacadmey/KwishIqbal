drop policy if exists payments_client_submit on public.payments;
create policy payments_client_submit on public.payments
for insert to authenticated
with check (
 status='pending'
 and exists (
  select 1 from public.invoices i
  join public.client_projects p on p.id=i.project_id
  where i.id=payments.invoice_id
    and p.client_id=(select auth.uid())
    and i.status in ('unpaid','partially_paid')
    and payments.amount <= i.amount - coalesce((
      select sum(v.amount) from public.payments v
      where v.invoice_id=i.id and v.status in ('pending','verified')
    ),0)
 )
);