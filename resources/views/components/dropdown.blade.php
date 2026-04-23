@props(['align' => 'right', 'width' => 'auto', 'contentClasses' => 'py-1'])

@php
$alignmentClasses = match ($align) {
    'left' => 'dropdown-menu-start',
    default => 'dropdown-menu-end',
};
@endphp

<div class="dropdown">
    <div data-bs-toggle="dropdown" aria-expanded="false" style="cursor: pointer;">
        {{ $trigger }}
    </div>

    <ul class="dropdown-menu shadow {{ $alignmentClasses }} {{ $contentClasses }}">
        {{ $content }}
    </ul>
</div>
