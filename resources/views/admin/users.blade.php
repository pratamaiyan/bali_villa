@extends('layouts.admin')

@section('title', 'Kelola Pengguna - Admin Bali Villa')

@section('content')

@php
    $roleCounts = App\Models\User::selectRaw('role, count(*) as c')->groupBy('role')->pluck('c', 'role');
    $summary = [
        ['Total pengguna', $roleCounts->sum(), 'text-palm-900'],
        ['Admin', $roleCounts['admin'] ?? 0, 'text-clay-600'],
        ['Customer', $roleCounts['customer'] ?? 0, 'text-palm-600'],
    ];
@endphp

<!-- Header -->
<div>
    <p class="eyebrow">Manajemen</p>
    <h1 class="mt-2 font-display text-3xl font-semibold tracking-tight text-palm-900 sm:text-4xl">Kelola pengguna</h1>
    <p class="mt-2 text-sm text-palm-900/65">Akun admin dan akun pelanggan lama. Booking baru tidak membuat akun.</p>
</div>

<!-- Summary -->
<div class="mt-8 grid grid-cols-1 gap-4 sm:grid-cols-3">
    @foreach($summary as [$label, $value, $color])
        <div class="card p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-palm-900/55">{{ $label }}</p>
            <p class="mt-2 font-display text-3xl font-semibold {{ $color }}">{{ $value }}</p>
        </div>
    @endforeach
</div>

<!-- Table -->
<div class="card mt-8 overflow-hidden">
    @if($users->count() > 0)
        <div class="overflow-x-auto">
            <table class="table-stack w-full min-w-[56rem] text-sm">
                <thead>
                    <tr class="border-b border-sand-100 bg-sand-50 text-left text-xs font-semibold uppercase tracking-wider text-palm-900/55">
                        <th class="px-6 py-3.5">Pengguna</th>
                        <th class="px-6 py-3.5">Telepon</th>
                        <th class="px-6 py-3.5">Booking</th>
                        <th class="px-6 py-3.5">Total belanja</th>
                        <th class="px-6 py-3.5">Terdaftar</th>
                        <th class="px-6 py-3.5"><span class="sr-only">Aksi</span></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-sand-100">
                    @foreach($users as $user)
                        <tr class="transition hover:bg-sand-50">
                            <td data-head class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <span class="flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-full {{ $user->role === 'admin' ? 'bg-clay-500' : 'bg-palm-800' }} text-sm font-bold text-white">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                                    <div class="min-w-0">
                                        <p class="flex items-center gap-2 font-semibold text-palm-900">
                                            {{ $user->name }}
                                            @if($user->role === 'admin')
                                                <span class="rounded-full bg-clay-100 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider text-clay-700">Admin</span>
                                            @endif
                                        </p>
                                        <p class="truncate text-xs text-palm-900/55">{{ $user->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td data-label="Telepon" class="px-6 py-4 text-palm-900/75">{{ $user->phone ?? '-' }}</td>
                            <td data-label="Booking" class="px-6 py-4 font-semibold text-palm-900">{{ $user->bookings()->count() }}</td>
                            <td data-label="Total belanja" class="whitespace-nowrap px-6 py-4 font-semibold text-palm-900">Rp {{ number_format(abs($user->bookings()->sum('total_price')), 0, ',', '.') }}</td>
                            <td data-label="Terdaftar" class="whitespace-nowrap px-6 py-4 text-palm-900/75">{{ $user->created_at->format('d M Y') }}</td>
                            <td data-actions class="px-6 py-4">
                                <div class="flex items-center justify-end gap-4">
                                    <a href="{{ route('admin.user.show', $user->id) }}" class="font-semibold text-palm-800 hover:underline">Detail</a>
                                    @if($user->id !== auth()->id())
                                        <x-confirm-action
                                            :action="route('admin.user.delete', $user->id)"
                                            method="DELETE"
                                            title="Hapus pengguna?"
                                            :message="'Pengguna ' . $user->name . ' akan dihapus beserta seluruh data booking-nya. Tindakan ini tidak dapat dibatalkan.'"
                                            confirm="Ya, hapus">
                                            <x-slot:trigger>
                                                <button type="button" class="font-semibold text-red-600 hover:underline">Hapus</button>
                                            </x-slot:trigger>
                                        </x-confirm-action>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if($users->hasPages())
            <div class="border-t border-sand-100 bg-sand-50 px-6 py-4">
                {{ $users->links() }}
            </div>
        @endif
    @else
        <div class="px-6 py-20 text-center">
            <h3 class="font-display text-xl font-semibold text-palm-900">Belum ada pengguna</h3>
            <p class="mt-1 text-sm text-palm-900/60">Tidak ada pengguna untuk ditampilkan.</p>
        </div>
    @endif
</div>

@endsection
