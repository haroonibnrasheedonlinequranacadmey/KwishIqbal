create table if not exists public.portfolio_skills (
 id uuid primary key default gen_random_uuid(),
 category text not null,
 name text not null,
 display_order integer not null default 0,
 is_published boolean not null default true,
 created_at timestamptz not null default now(),
 updated_at timestamptz not null default now(),
 unique(category,name)
);
alter table public.portfolio_skills enable row level security;
drop policy if exists portfolio_skills_public_read on public.portfolio_skills;
create policy portfolio_skills_public_read on public.portfolio_skills
for select to anon,authenticated using(is_published or exists(select 1 from public.user_roles r where r.user_id=(select auth.uid()) and r.role='admin'));
drop policy if exists portfolio_skills_admin_all on public.portfolio_skills;
create policy portfolio_skills_admin_all on public.portfolio_skills
for all to authenticated using(exists(select 1 from public.user_roles r where r.user_id=(select auth.uid()) and r.role='admin'))
with check(exists(select 1 from public.user_roles r where r.user_id=(select auth.uid()) and r.role='admin'));
grant select on public.portfolio_skills to anon,authenticated;
grant insert,update,delete on public.portfolio_skills to authenticated;
alter table public.portfolio_projects add column if not exists is_featured boolean not null default false;
alter table public.blog_posts add column if not exists seo_title text;
alter table public.blog_posts add column if not exists meta_description text;
alter table public.blog_posts add column if not exists category_id uuid references public.blog_categories(id) on delete set null;
create index if not exists portfolio_skills_category_order_idx on public.portfolio_skills(category,display_order);
create index if not exists portfolio_projects_public_order_idx on public.portfolio_projects(is_published,is_featured,display_order);
create index if not exists blog_posts_public_published_idx on public.blog_posts(status,published_at desc);