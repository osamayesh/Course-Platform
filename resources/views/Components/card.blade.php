@props([
    'class' => ''
])

<div {{ $attributes->merge([
    'class' => 'rounded-xl border bg-white text-gray-900 shadow ' . $class
]) }}>
    {{ $slot }}
</div>
