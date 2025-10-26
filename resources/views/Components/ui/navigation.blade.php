@props([
    'links' => [],
    'activeLink' => '',
    'class' => ''
])

<nav {{ $attributes->merge(['class' => 'hidden md:flex ' . $class]) }}>
    <ul class="flex gap-8">
        @foreach($links as $link)
            <li>
                <a
                    href="{{ $link['url'] ?? '#' }}"
                    class="font-medium text-white text-[22px] {{ 
                        ($activeLink === $link['name']) ? 'font-bold' : '' 
                    }}"
                >
                    {{ $link['name'] }}
                </a>
            </li>
        @endforeach
    </ul>
</nav> 