@props(['messages'])

@if ($messages)
    <div {{ $attributes->merge(['class' => 'alert alert-danger pb-0 shadow-sm']) }} role="alert">
        <ul class="list-unstyled mb-2">
            @foreach ((array) $messages as $message)
                <li class="fw-medium">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ $message }}
                </li>
            @endforeach
        </ul>
    </div>
@endif
