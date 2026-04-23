@props(['disabled' => false])

<input @disabled($disabled) 
    {{ $attributes->merge(['class' => 'form-control bg-zinc-950 text-white border-white border-opacity-10 shadow-sm focus:border-indigo-600 focus:ring-1 focus:ring-indigo-600']) }} 
>
