-- Angka dashboard dan laporan admin dihitung di database: API Supabase membatasi jumlah baris per
-- permintaan, jadi menjumlahkan di aplikasi akan salah begitu pesanannya banyak.
create or replace function public.admin_booking_stats()
returns jsonb
language sql
stable
set search_path = ''
as $$
    select jsonb_build_object(
        'total', count(*),
        'guests', count(distinct lower(email)),
        'revenue', coalesce(sum(total_price) filter (where status <> 'cancelled'), 0),
        'pending', count(*) filter (where status = 'pending'),
        'confirmed', count(*) filter (where status = 'confirmed'),
        'completed', count(*) filter (where status = 'completed'),
        'cancelled', count(*) filter (where status = 'cancelled')
    )
    from public.bookings;
$$;

revoke execute on function public.admin_booking_stats() from public, anon, authenticated;
grant execute on function public.admin_booking_stats() to service_role;
