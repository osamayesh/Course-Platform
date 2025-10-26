@props([
    'class' => ''
])

<div {{ $attributes->merge([
    'class' => 'text-sm text-gray-500 ' . $class
]) }}>
    {{ $slot }}
</div> 