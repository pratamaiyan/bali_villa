@extends('layouts.admin')

@section('title', 'Pesan Masuk - Admin Bali Villa')

@section('content')

<!-- Header -->
<div>
    <p class="eyebrow">Manajemen</p>
    <h1 class="mt-2 font-display text-3xl font-semibold tracking-tight text-palm-900 sm:text-4xl">Pesan masuk</h1>
    <p class="mt-2 text-sm text-palm-900/65">Pesan yang dikirim pengunjung lewat halaman Kontak.</p>
</div>

<!-- Summary -->
<div class="mt-8 grid grid-cols-1 gap-4 sm:grid-cols-2">
    <div class="card p-5">
        <p class="text-xs font-semibold uppercase tracking-wider text-palm-900/55">Total pesan</p>
        <p class="mt-2 font-display text-3xl font-semibold text-palm-900">{{ $totalMessages }}</p>
    </div>
    <div class="card p-5">
        <p class="text-xs font-semibold uppercase tracking-wider text-palm-900/55">Belum dibaca</p>
        <p class="mt-2 font-display text-3xl font-semibold text-clay-600">{{ $unreadMessages }}</p>
    </div>
</div>

<!-- Filter -->
<div class="mt-8 flex flex-wrap items-center justify-between gap-3">
    <div class="inline-flex rounded-full border border-sand-200 bg-white p-1 text-sm font-semibold">
        <a href="{{ route('admin.messages') }}" class="rounded-full px-5 py-2 transition {{ $filter === 'all' ? 'bg-palm-800 text-white' : 'text-palm-900/70 hover:text-palm-900' }}">Semua</a>
        <a href="{{ route('admin.messages', ['filter' => 'unread']) }}" class="rounded-full px-5 py-2 transition {{ $filter === 'unread' ? 'bg-palm-800 text-white' : 'text-palm-900/70 hover:text-palm-900' }}">Belum dibaca</a>
    </div>

    @if($unreadMessages > 0)
        <form method="POST" action="{{ route('admin.messages.read-all') }}">
            @csrf
            <button type="submit" class="btn-ghost !py-2.5">Tandai semua sudah dibaca</button>
        </form>
    @endif
</div>

<!-- List -->
<div class="card mt-4 overflow-hidden">
    @if($messages->count() > 0)
        <div class="divide-y divide-sand-100">
            @foreach($messages as $msg)
                <div class="flex items-start gap-4 px-6 py-5 transition hover:bg-sand-50 {{ $msg->is_read ? '' : 'bg-clay-50/40' }}">
                    <span class="mt-2 h-2.5 w-2.5 flex-shrink-0 rounded-full {{ $msg->is_read ? 'bg-transparent' : 'bg-clay-500' }}" title="{{ $msg->is_read ? 'Sudah dibaca' : 'Belum dibaca' }}"></span>

                    <a href="{{ route('admin.message.show', $msg) }}" class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-x-3 gap-y-1">
                            <p class="{{ $msg->is_read ? 'font-medium' : 'font-bold' }} text-palm-900">{{ $msg->name }}</p>
                            <span class="rounded-full bg-palm-50 px-2.5 py-0.5 text-[11px] font-semibold text-palm-700 ring-1 ring-inset ring-palm-200">{{ $msg->subject_label }}</span>
                        </div>
                        <p class="mt-0.5 truncate text-xs text-palm-900/55">{{ $msg->email }}</p>
                        <p class="mt-2 line-clamp-2 text-sm text-palm-900/75">{{ $msg->message }}</p>
                        <p class="mt-2 flex items-center gap-1.5 text-xs {{ $msg->is_read ? 'text-palm-600' : 'font-semibold text-clay-600' }}">
                            @if($msg->is_read)
                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                Sudah dibaca{{ $msg->read_at ? ' · ' . $msg->read_at->format('d M Y, H:i') : '' }}{{ $msg->reader ? ' oleh ' . $msg->reader->name : '' }}
                            @else
                                Belum dibaca
                            @endif
                        </p>
                    </a>

                    <div class="flex flex-shrink-0 flex-col items-end gap-2 text-right">
                        <p class="whitespace-nowrap text-xs text-palm-900/55" title="{{ $msg->created_at->format('d M Y H:i') }}">{{ $msg->created_at->diffForHumans() }}</p>
                        @unless($msg->is_read)
                            <form method="POST" action="{{ route('admin.message.read', $msg) }}">
                                @csrf
                                <button type="submit" class="py-1.5 text-xs font-semibold text-palm-800 hover:underline">Tandai dibaca</button>
                            </form>
                        @endunless
                        <x-confirm-action
                            :action="route('admin.message.delete', $msg)"
                            method="DELETE"
                            title="Hapus pesan?"
                            :message="'Pesan dari ' . $msg->name . ' akan dihapus permanen. Tindakan ini tidak dapat dibatalkan.'"
                            confirm="Ya, hapus">
                            <x-slot:trigger>
                                <button type="button" class="py-1.5 text-xs font-semibold text-red-600 hover:underline">Hapus</button>
                            </x-slot:trigger>
                        </x-confirm-action>
                    </div>
                </div>
            @endforeach
        </div>

        @if($messages->hasPages())
            <div class="border-t border-sand-100 bg-sand-50 px-6 py-4">
                {{ $messages->links() }}
            </div>
        @endif
    @else
        <div class="px-6 py-20 text-center">
            <h3 class="font-display text-xl font-semibold text-palm-900">{{ $filter === 'unread' ? 'Tidak ada pesan baru' : 'Belum ada pesan' }}</h3>
            <p class="mt-1 text-sm text-palm-900/60">Pesan dari halaman Kontak akan muncul di sini.</p>
        </div>
    @endif
</div>

@endsection
