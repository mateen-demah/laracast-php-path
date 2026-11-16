@props(['status'])

@php
    $classes = match ($status) {
        'in_progress' => 'bg-amber-100 text-amber-800',
        'completed' => 'bg-green-100 text-green-800',
        default => 'bg-gray-200 text-gray-700',
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-block rounded-full px-2.5 py-0.5 text-xs font-medium {$classes}"]) }}>
    {{ $slot }}
</span>
