@props([
    'class' => ''
])

<div {{ $attributes->merge([
    'class' => 'font-semibold leading-none tracking-tight ' . $class
]) }}>
    {{ $slot }}
</div> 