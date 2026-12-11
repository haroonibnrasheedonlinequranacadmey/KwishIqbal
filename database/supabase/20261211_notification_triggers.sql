create or replace function public.notify_admins_on_inquiry()
returns trigger language plpgsql security definer set search_path=''
as $function$
begin
  insert into public.notifications(user_id,title,body,link_url)
  select r.user_id,'New website inquiry',coalesce(new.name,'A visitor')||' submitted a new inquiry.','/portal-admin/inquiries.php'
  from public.user_roles r where r.role='admin';
  return new;
end;
$function$;
revoke all on function public.notify_admins_on_inquiry() from public,anon,authenticated;
drop trigger if exists notify_admins_after_inquiry on public.inquiries;
create trigger notify_admins_after_inquiry after insert on public.inquiries
for each row execute function public.notify_admins_on_inquiry();

create or replace function public.notify_admins_on_project_request()
returns trigger language plpgsql security definer set search_path=''
as $function$
begin
  if new.status='requested' then
    insert into public.notifications(user_id,title,body,link_url)
    select r.user_id,'New client project request',new.title,'/portal-admin/projects.php'
    from public.user_roles r where r.role='admin';
  end if;
  return new;
end;
$function$;
revoke all on function public.notify_admins_on_project_request() from public,anon,authenticated;
drop trigger if exists notify_admins_after_project_request on public.client_projects;
create trigger notify_admins_after_project_request after insert on public.client_projects
for each row execute function public.notify_admins_on_project_request();

create or replace function public.notify_project_message_participants()
returns trigger language plpgsql security definer set search_path=''
as $function$
declare project_client uuid;
begin
  select p.client_id into project_client from public.client_projects p where p.id=new.project_id;
  if project_client is null then return new; end if;
  if new.sender_id=project_client then
    insert into public.notifications(user_id,title,body,link_url)
    select r.user_id,'New client project message',left(new.message,180),'/portal-admin/messages.php'
    from public.user_roles r where r.role='admin';
  else
    insert into public.notifications(user_id,title,body,link_url)
    values(project_client,'New project message',left(new.message,180),'/client/messages.php');
  end if;
  return new;
end;
$function$;
revoke all on function public.notify_project_message_participants() from public,anon,authenticated;
drop trigger if exists notify_project_message on public.project_messages;
create trigger notify_project_message after insert on public.project_messages
for each row execute function public.notify_project_message_participants();

create or replace function public.notify_admins_on_revision_request()
returns trigger language plpgsql security definer set search_path=''
as $function$
begin
  insert into public.notifications(user_id,title,body,link_url)
  select r.user_id,'New revision request',new.title,'/portal-admin/projects.php'
  from public.user_roles r where r.role='admin';
  return new;
end;
$function$;
revoke all on function public.notify_admins_on_revision_request() from public,anon,authenticated;
drop trigger if exists notify_admins_after_revision_request on public.project_revisions;
create trigger notify_admins_after_revision_request after insert on public.project_revisions
for each row execute function public.notify_admins_on_revision_request();
