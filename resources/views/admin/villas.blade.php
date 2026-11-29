@extends('layouts.admin')

@section('title', 'Kelola Villa - Admin Bali Villa')

@section('content')

@php
    $villaTotal = App\Models\Villa::count();
    $villaActive = App\Models\Villa::where('is_active', true)->count();
    $summary = [
        ['Total villa', $villaTotal, 'text-palm-900'],
        ['Aktif', $villaActive, 'text-palm-600'],
        ['Nonaktif', $villaTotal - $villaActive, 'text-red-600'],
    ];
@endphp

<!-- Header -->
<div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <p class="eyebrow">Manajemen</p>
        <h1 class="mt-2 font-display text-3xl font-semibold tracking-tight text-palm-900 sm:text-4xl">Kelola villa</h1>
        <p class="mt-2 text-sm text-palm-900/65">Tambah, edit, atau hapus villa dari sistem.</p>
    </div>
    <a href="{{ route('admin.villa.create') }}" class="btn-solid self-start sm:self-auto">
        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14M5 12h14"/></svg>
        Tambah villa
    </a>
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
    @if($villas->count() > 0)
        <div class="overflow-x-auto">
            <table class="table-stack w-full min-w-[52rem] text-sm">
                <thead>
                    <tr class="border-b border-sand-100 bg-sand-50 text-left text-xs font-semibold uppercase tracking-wider text-palm-900/55">
                        <th class="px-6 py-3.5">Villa</th>
                        <th class="px-6 py-3.5">Harga / malam</th>
                        <th class="px-6 py-3.5">Rating</th>
                        <th class="px-6 py-3.5">Status</th>
                        <th class="px-6 py-3.5"><span class="sr-only">Aksi</span></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-sand-100">
                    @foreach($villas as $villa)
                        <tr class="transition hover:bg-sand-50">
                            <td data-head class="px-6 py-4">
                                <div class="flex items-center gap-4">
                                    <div class="h-14 w-20 flex-shrink-0 overflow-hidden rounded-xl bg-sand-200">
                                        @if($villa->image_url)
                                            <img src="{{ $villa->image_url }}" alt="{{ $villa->name }}" class="h-full w-full object-cover">
                                        @endif
                                    </div>
                                    <div class="min-w-0">
                                        <p class="truncate font-semibold text-palm-900">{{ $villa->name }}</p>
                                        <p class="mt-0.5 flex items-center gap-1 text-xs text-palm-900/55">
                                            <svg class="h-3 w-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21s7-6.2 7-11a7 7 0 10-14 0c0 4.8 7 11 7 11zm0-8a3 3 0 100-6 3 3 0 000 6z"/></svg>
                                            {{ $villa->location }}
                                        </p>
                                    </div>
                                </div>
                            </td>
                            <td data-label="Harga / malam" class="whitespace-nowrap px-6 py-4 font-semibold text-palm-900">Rp {{ number_format($villa->price_per_night, 0, ',', '.') }}</td>
                            <td data-label="Rating" class="whitespace-nowrap px-6 py-4">
                                <span class="inline-flex items-center gap-1.5">
                                    <svg class="h-4 w-4 text-clay-500" fill="currentColor" viewBox="0 0 20 20"><path d="M9.05 2.93c.3-.92 1.6-.92 1.9 0l1.07 3.29a1 1 0 00.95.69h3.46c.97 0 1.37 1.24.59 1.81l-2.8 2.03a1 1 0 00-.36 1.12l1.07 3.29c.3.92-.76 1.69-1.54 1.12l-2.8-2.03a1 1 0 00-1.18 0l-2.8 2.03c-.78.57-1.84-.2-1.54-1.12l1.07-3.29a1 1 0 00-.36-1.12L2.98 8.72c-.78-.57-.38-1.81.59-1.81h3.46a1 1 0 00.95-.69l1.07-3.29z"/></svg>
                                    <span class="font-semibold text-palm-900">{{ number_format($villa->rating, 1) }}</span>
                                    <span class="text-xs text-palm-900/50">({{ $villa->review_count }})</span>
                                </span>
                            </td>
                            <td data-label="Status" class="px-6 py-4">
                                @if($villa->is_active)
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-palm-50 px-3 py-1 text-xs font-semibold text-palm-700 ring-1 ring-inset ring-palm-200"><span class="h-1.5 w-1.5 rounded-full bg-palm-500"></span>Aktif</span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-red-50 px-3 py-1 text-xs font-semibold text-red-700 ring-1 ring-inset ring-red-200"><span class="h-1.5 w-1.5 rounded-full bg-red-500"></span>Nonaktif</span>
                                @endif
                            </td>
                            <td data-actions class="px-6 py-4">
                                <div class="flex items-center justify-end gap-4">
                                    <a href="{{ route('admin.villa.edit', $villa->id) }}" class="font-semibold text-palm-800 hover:underline">Edit</a>
                                    <x-confirm-action
                                        :action="route('admin.villa.delete', $villa->id)"
                                        title="Hapus villa?"
                                        :message="'Villa ' . $villa->name . ' akan dihapus permanen. Tindakan ini tidak dapat dibatalkan.'"
                                        confirm="Ya, hapus">
                                        <x-slot:trigger>
                                            <button type="button" class="font-semibold text-red-600 hover:underline">Hapus</button>
                                        </x-slot:trigger>
                                    </x-confirm-action>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if($villas->hasPages())
            <div class="border-t border-sand-100 bg-sand-50 px-6 py-4">
                {{ $villas->links() }}
            </div>
        @endif
    @else
        <div class="px-6 py-20 text-center">
            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-sand-200">
                <x-icon name="bedroom" class="h-8 w-8" />
            </div>
            <h3 class="mt-5 font-display text-xl font-semibold text-palm-900">Belum ada villa</h3>
            <p class="mt-1 text-sm text-palm-900/60">Mulai tambahkan villa pertama ke dalam sistem.</p>
            <a href="{{ route('admin.villa.create') }}" class="btn-solid mt-6">Tambah villa pertama</a>
        </div>
    @endif
</div>

@endsection
