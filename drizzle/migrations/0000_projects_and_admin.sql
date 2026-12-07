create type public.app_role as enum ('admin','user');
create table public.user_roles (
  id uuid primary key default gen_random_uuid(),
  user_id uuid references auth.users(id) on delete cascade not null,
  role app_role not null,
  unique (user_id, role)
);
grant select on public.user_roles to authenticated;
grant all on public.user_roles to service_role;
alter table public.user_roles enable row level security;
create policy "own roles readable" on public.user_roles for select to authenticated using (user_id = auth.uid());

create or replace function public.has_role(_user_id uuid, _role app_role)
returns boolean language sql stable security definer set search_path = public
as $$ select exists (select 1 from public.user_roles where user_id = _user_id and role = _role) $$;
revoke execute on function public.has_role(uuid, public.app_role) from public, anon;
grant execute on function public.has_role(uuid, public.app_role) to authenticated, service_role;

create or replace function public.handle_new_user_role()
returns trigger language plpgsql security definer set search_path = public
as $$
begin
  if not exists (select 1 from public.user_roles where role = 'admin') then
    insert into public.user_roles(user_id, role) values (new.id, 'admin');
  else
    insert into public.user_roles(user_id, role) values (new.id, 'user');
  end if;
  return new;
end $$;
create trigger on_auth_user_created_role after insert on auth.users
for each row execute function public.handle_new_user_role();

create table public.projects (
  id uuid primary key default gen_random_uuid(),
  title text not null,
  category text not null default '',
  year int not null default extract(year from now())::int,
  description text not null default '',
  tags text[] not null default '{}',
  image_url text not null default '',
  link text not null default '',
  sort_order int not null default 0,
  created_at timestamptz not null default now()
);
grant select on public.projects to anon, authenticated;
grant insert, update, delete on public.projects to authenticated;
grant all on public.projects to service_role;
alter table public.projects enable row level security;
create policy "projects public read" on public.projects for select to anon, authenticated using (true);
create policy "admins insert" on public.projects for insert to authenticated with check (public.has_role(auth.uid(),'admin'));
create policy "admins update" on public.projects for update to authenticated using (public.has_role(auth.uid(),'admin'));
create policy "admins delete" on public.projects for delete to authenticated using (public.has_role(auth.uid(),'admin'));

create policy "admins upload images" on storage.objects for insert to authenticated with check (bucket_id = 'project-images' and public.has_role(auth.uid(),'admin'));
create policy "admins read images" on storage.objects for select to authenticated using (bucket_id = 'project-images' and public.has_role(auth.uid(),'admin'));
create policy "admins delete images" on storage.objects for delete to authenticated using (bucket_id = 'project-images' and public.has_role(auth.uid(),'admin'));

insert into public.projects (title, category, year, description, tags, image_url, sort_order) values
('Kai','Brand Identity',2025,'A calm wellness brand with a complete identity and packaging system.','{Branding,Packaging}','https://images.unsplash.com/photo-1600857062241-98e5dba7f214?w=800',1),
('Pulse','Mobile App',2024,'A fitness tracking app that turns daily progress into motivation.','{Web,UI/UX}','https://images.unsplash.com/photo-1512941937669-90a1b58e7e9c?w=800',2),
('Lumen','Website',2024,'An immersive website for a modern architecture studio.','{Web,3D}','https://images.unsplash.com/photo-1487958449943-2429e8be8625?w=800',3),
('Terra','Platform',2023,'Data dashboard for an environmental tech company.','{Web,Dashboard}','https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=800',4),
('Chromatic','Creative',2023,'Bold visual campaign with 3D and motion.','{3D,Motion}','https://images.unsplash.com/photo-1618005182384-a83a8bd57fbe?w=800',5),
('Silva','Branding',2024,'Nature-inspired brand system for an outdoor label.','{Branding}','https://images.unsplash.com/photo-1441974231531-c6227db76b6e?w=800',6),
('Orbit','E-commerce',2025,'A fast online store with a seamless checkout.','{Web,Shop}','https://images.unsplash.com/photo-1460925895917-afdab827c52f?w=800',7),
('Nova','Motion',2025,'Animated product launch film.','{Motion}','https://images.unsplash.com/photo-1550745165-9bc0b252726f?w=800',8);