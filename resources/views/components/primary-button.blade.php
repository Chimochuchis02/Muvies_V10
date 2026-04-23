<button {{ $attributes->merge(['type' => 'submit', 'class' => 'btn btn-indigo shadow-sm fw-black uppercase small px-4 py-2 rounded-3 transition-all']) }}>
    {{ $slot }}
</button>

<style>
    .btn-indigo {
        background-color: #6366f1;
        border-color: #6366f1;
        color: white;
    }
    .btn-indigo:hover {
        background-color: #4f46e5;
        border-color: #4f46e5;
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(99, 102, 241, 0.4);
    }
</style>
