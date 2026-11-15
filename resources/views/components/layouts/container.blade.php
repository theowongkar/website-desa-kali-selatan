@props([
    'layout' => 'public',
])

<div
    {{ $attributes->class([
        'mx-auto w-full',
    
        // Public layout
        'container p-6 sm:p-8 lg:p-10' => $layout === 'public',
    
        // Admin layout
        'p-5 sm:p-6 lg:p-8' => $layout === 'admin',
    ]) }}>
    {{ $slot }}
</div>
