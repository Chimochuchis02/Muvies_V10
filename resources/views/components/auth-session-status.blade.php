@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'alert alert-success fw-medium shadow-sm']) }} role="alert">
        {{ $status }}
    </div>
@endif
