@props(['value'])

<label {{ $attributes->merge(['class' => 'form-label small fw-black text-secondary uppercase tracking-widest mb-2']) }}>
    {{ $value ?? $slot }}
</label>