@props([
    'name',
    'light' => false, // true untuk latar gelap (ikon dibalik jadi putih)
])
{{-- Ikon PNG dari public/image/{name}.png. Ukuran lewat class (mis. h-5 w-5). --}}
<img src="{{ asset('image/' . $name . '.png') }}"
     alt=""
     aria-hidden="true"
     decoding="async"
     {{ $attributes->merge(['class' => 'inline-block flex-shrink-0 object-contain ' . ($light ? 'invert opacity-90' : 'opacity-80')]) }}>
