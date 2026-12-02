-- Pembatas jumlah kiriman form (pengganti throttle:5,1 di Laravel), tanpa layanan tambahan.
-- Penghitung per jendela waktu tetap: kunci = cakupan + hash alamat IP (lihat src/lib/rate-limit.ts),
-- jadi alamat IP aslinya tidak tersimpan. Tabelnya di skema app_private, yang tidak terbuka lewat Data API.

create table app_private.rate_limits (
    key text not null,
    window_start timestamptz not null,
    hits integer not null default 0,
    primary key (key, window_start)
);
create index rate_limits_window_idx on app_private.rate_limits (window_start);

-- Catat satu kiriman; true bila masih di bawah batas p_max dalam jendela p_window_seconds
create or replace function public.rate_limit_hit(p_key text, p_max integer, p_window_seconds integer)
returns boolean
language plpgsql
security definer
set search_path = ''
as $$
declare
    current_window timestamptz := to_timestamp(floor(extract(epoch from now()) / p_window_seconds) * p_window_seconds);
    total integer;
begin
    insert into app_private.rate_limits (key, window_start, hits)
    values (p_key, current_window, 1)
    on conflict (key, window_start) do update set hits = app_private.rate_limits.hits + 1
    returning hits into total;

    -- Sesekali buang jendela lama agar tabelnya tidak terus membesar
    if random() < 0.02 then
        delete from app_private.rate_limits where window_start < now() - interval '1 day';
    end if;

    return total <= p_max;
end;
$$;

revoke execute on function public.rate_limit_hit(text, integer, integer) from public, anon, authenticated;
grant execute on function public.rate_limit_hit(text, integer, integer) to service_role;
