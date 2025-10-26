@props([
    'currentPage' => 1,
    'totalPages' => 1,
    'class' => ''
])

<nav {{ $attributes->merge(['class' => 'flex justify-center mt-8 ' . $class]) }}>
    <div class="flex gap-2">
        @for($i = 1; $i <= $totalPages; $i++)
            <a 
                href="?page={{ $i }}" 
                class="w-11 h-11 rounded flex items-center justify-center text-lg font-semibold transition-colors {{
                    $currentPage == $i 
                        ? 'bg-orange-400 text-white' 
                        : 'border border-gray-900 text-orange-400 hover:bg-orange-50'
                }}"
            >
                {{ $i }}
            </a>
        @endfor
    </div>
</nav> 