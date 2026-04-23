@props(['active'])

@php
$classes = ($active ?? false)
            ? 'nav-link active bg-primary bg-opacity-10 border-start border-4 border-primary ps-3 py-2 fw-bold text-primary'
            : 'nav-link border-start border-4 border-transparent ps-3 py-2 text-secondary hover-bg-light';
@endphp

<a {{ $attributes->merge(['class' => "block w-100 text-start $classes"]) }} style="text-decoration: none;">
    {{ $slot }}
</a>
