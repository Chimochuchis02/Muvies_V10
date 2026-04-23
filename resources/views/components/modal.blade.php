@props([
    'name',
    'show' => false,
    'maxWidth' => 'md'
])

@php
$maxWidth = [
    'sm' => 'modal-sm',
    'md' => '',
    'lg' => 'modal-lg',
    'xl' => 'modal-xl',
    '2xl' => 'modal-xl', 
][$maxWidth] ?? '';
@endphp

<div 
    class="modal fade @if($show) show @endif" 
    id="{{ $name }}" 
    tabindex="-1" 
    aria-labelledby="{{ $name }}Label" 
    aria-hidden="true"
    @if($show) style="display: block;" @endif
>
    <div class="modal-dialog modal-dialog-centered {{ $maxWidth }}">
        <div class="modal-content shadow-lg border-0">
            <div class="modal-body p-0">
                {{ $slot }}
            </div>
        </div>
    </div>
</div>

@if($show)
    <div class="modal-backdrop fade show"></div>
@endif