<button {{ $attributes->merge(['type' => 'submit', 'class' => 'btn btn-danger btn-sm fw-bold text-uppercase']) }}>
    {{ $slot }}
</button>