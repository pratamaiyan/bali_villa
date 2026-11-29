@extends('layouts.admin')

@section('title', 'Detail Pesan - Admin Bali Villa')

@section('content')

@php
    $replySubject = rawurlencode('Re: ' . $message->subject_label . ' - Bali Villa');
@endphp

<a href="{{ route('admin.messages') }}" class="inline-flex items-center gap-1.5 py-2 text-sm font-medium text-palm-900/60 transition hover:text-palm-900">
    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
    Kembali ke pesan
</a>

<!-- Header -->
<div class="mt-5">
    <p class="eyebrow">{{ $message->subject_label }}</p>
    <h1 class="mt-2 font-display text-3xl font-semibold tracking-tight text-palm-900 sm:text-4xl">Pesan dari {{ $message->name }}</h1>
    <p class="mt-2 text-sm text-palm-900/60">Diterima {{ $message->created_at->format('d M Y, H:i') }} &middot; {{ $message->created_at->diffForHumans() }}</p>
    <p class="mt-3 inline-flex items-center gap-2 rounded-full bg-palm-50 px-4 py-1.5 text-xs font-semibold text-palm-700 ring-1 ring-inset ring-palm-200">
        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
        Sudah dibaca{{ $message->read_at ? ' · ' . $message->read_at->format('d M Y, H:i') : '' }}{{ $message->reader ? ' oleh ' . $message->reader->name : '' }}
    </p>
</div>

<div class="mt-8 grid grid-cols-1 gap-6 lg:grid-cols-3">

    <!-- Isi pesan -->
    <div class="lg:col-span-2">
        <div class="card p-6 sm:p-8">
            <h2 class="font-display text-xl font-semibold text-palm-900">Isi pesan</h2>
            <p class="mt-5 whitespace-pre-line break-words text-sm leading-7 text-palm-900/80">{{ $message->message }}</p>
        </div>
    </div>

    <!-- Pengirim -->
    <aside class="space-y-4">
        <div class="card divide-y divide-sand-100 text-sm">
            <div class="p-5">
                <p class="text-xs font-semibold uppercase tracking-wider text-palm-900/55">Nama</p>
                <p class="mt-1 font-semibold text-palm-900">{{ $message->name }}</p>
            </div>
            <div class="p-5">
                <p class="text-xs font-semibold uppercase tracking-wider text-palm-900/55">Email</p>
                <a href="mailto:{{ $message->email }}" class="mt-1 block break-all font-semibold text-palm-800 hover:underline">{{ $message->email }}</a>
            </div>
            <div class="p-5">
                <p class="text-xs font-semibold uppercase tracking-wider text-palm-900/55">Telepon</p>
                @if($message->phone)
                    <a href="tel:{{ $message->phone }}" class="mt-1 block font-semibold text-palm-800 hover:underline">{{ $message->phone }}</a>
                @else
                    <p class="mt-1 text-palm-900/50">-</p>
                @endif
            </div>
            <div class="p-5">
                <p class="text-xs font-semibold uppercase tracking-wider text-palm-900/55">Akun</p>
                @if($message->user)
                    <a href="{{ route('admin.user.show', $message->user) }}" class="mt-1 block font-semibold text-palm-800 hover:underline">{{ $message->user->name }}</a>
                @else
                    <p class="mt-1 text-palm-900/50">Tamu (tidak login)</p>
                @endif
            </div>
        </div>

        <a href="mailto:{{ $message->email }}?subject={{ $replySubject }}" class="btn-solid w-full">Balas via email</a>

        <form method="POST" action="{{ route('admin.message.unread', $message) }}">
            @csrf
            <button type="submit" class="btn-ghost w-full">Tandai belum dibaca</button>
        </form>

        <div class="text-center">
            <x-confirm-action
                :action="route('admin.message.delete', $message)"
                method="DELETE"
                title="Hapus pesan?"
                :message="'Pesan dari ' . $message->name . ' akan dihapus permanen. Tindakan ini tidak dapat dibatalkan.'"
                confirm="Ya, hapus">
                <x-slot:trigger>
                    <button type="button" class="py-2 text-sm font-semibold text-red-600 hover:underline">Hapus pesan</button>
                </x-slot:trigger>
            </x-confirm-action>
        </div>
    </aside>
</div>

@endsection
