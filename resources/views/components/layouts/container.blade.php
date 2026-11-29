@props([
    'layout' => 'public',
])

<div
    {{ $attributes->class([
        'mx-auto w-full',
    
        // Public layout
        'container p-6 sm:p-8 lg:p-10' => $layout === 'public',
    
        // Admin layout
        'p-4' => $layout === 'admin',
    ]) }}>
    {{ $slot }}
</div>
