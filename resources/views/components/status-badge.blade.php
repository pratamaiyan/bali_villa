 @props(['status'])
@php
    $map = [
        'pending'   => ['Menunggu',     'bg-amber-50 text-amber-700 ring-amber-200',   'bg-amber-500'],
        'confirmed' => ['Dikonfirmasi', 'bg-sky-50 text-sky-700 ring-sky-200',         'bg-sky-500'],
        'completed' => ['Selesai',      'bg-palm-50 text-palm-700 ring-palm-200',      'bg-palm-500'],
        'cancelled' => ['Dibatalkan',   'bg-red-50 text-red-700 ring-red-200',         'bg-red-500'],
    ];
    [$text, $classes, $dot] = $map[$status] ?? [ucfirst($status), 'bg-gray-50 text-gray-700 ring-gray-200', 'bg-gray-400'];
@endphp
<span {{ $attributes->merge(['class' => "inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-semibold ring-1 ring-inset $classes"]) }}>
    <span class="h-1.5 w-1.5 rounded-full {{ $dot }}"></span>{{ $text }}
</span>
