create table if not exists public.portfolio_videos (
 id uuid primary key default gen_random_uuid(),
 title text not null check (char_length(title) between 1 and 180),
 youtube_url text not null,
 youtube_video_id text not null check (youtube_video_id ~ '^[A-Za-z0-9_-]{11}$'),
 thumbnail_url text not null,
 thumbnail_path text,
 is_published boolean not null default false,
 display_order integer not null default 0,
 created_by uuid references auth.users(id) on delete set null,
 created_at timestamptz not null default now(),
 updated_at timestamptz not null default now()
);
alter table public.portfolio_videos enable row level security;
drop policy if exists portfolio_videos_public_read on public.portfolio_videos;
create policy portfolio_videos_public_read on public.portfolio_videos for select to anon, authenticated using (is_published = true);
drop policy if exists portfolio_videos_admin_all on public.portfolio_videos;
create policy portfolio_videos_admin_all on public.portfolio_videos for all to authenticated
 using (exists (select 1 from public.user_roles r where r.user_id=(select auth.uid()) and r.role='admin'))
 with check (exists (select 1 from public.user_roles r where r.user_id=(select auth.uid()) and r.role='admin'));
grant select on public.portfolio_videos to anon, authenticated;
grant insert, update, delete on public.portfolio_videos to authenticated;
insert into storage.buckets (id,name,public,file_size_limit,allowed_mime_types)
values ('video-thumbnails','video-thumbnails',true,5242880,array['image/jpeg','image/png','image/webp','image/gif'])
on conflict (id) do update set public=true,file_size_limit=5242880,allowed_mime_types=array['image/jpeg','image/png','image/webp','image/gif'];
drop policy if exists video_thumbnails_admin_upload on storage.objects;
create policy video_thumbnails_admin_upload on storage.objects for insert to authenticated with check (bucket_id='video-thumbnails' and exists (select 1 from public.user_roles r where r.user_id=(select auth.uid()) and r.role='admin'));
drop policy if exists video_thumbnails_admin_update on storage.objects;
create policy video_thumbnails_admin_update on storage.objects for update to authenticated using (bucket_id='video-thumbnails' and exists (select 1 from public.user_roles r where r.user_id=(select auth.uid()) and r.role='admin')) with check (bucket_id='video-thumbnails' and exists (select 1 from public.user_roles r where r.user_id=(select auth.uid()) and r.role='admin'));
drop policy if exists video_thumbnails_admin_delete on storage.objects;
create policy video_thumbnails_admin_delete on storage.objects for delete to authenticated using (bucket_id='video-thumbnails' and exists (select 1 from public.user_roles r where r.user_id=(select auth.uid()) and r.role='admin'));
