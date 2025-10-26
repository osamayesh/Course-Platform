@props([
    'tabs' => [],
    'active' => '',
    'class' => ''
])

<div {{ $attributes->merge(['class' => 'w-full ' . $class]) }}>
    <div class="flex bg-transparent border-b">
        @foreach($tabs as $key => $tab)
            <button 
                type="button"
                class="px-6 py-4 text-lg font-medium transition-colors border-b-2 {{ 
                    $active === $key 
                        ? 'border-orange-400 text-orange-400 bg-white' 
                        : 'border-transparent text-gray-600 bg-white hover:text-orange-400' 
                }}"
                onclick="setActiveTab('{{ $key }}')"
            >
                {{ $tab }}
            </button>
        @endforeach
    </div>
    
    {{ $slot }}
</div>

<script>
function setActiveTab(tabKey) {
    // Simple tab switching - you can enhance this with Alpine.js or similar
    const url = new URL(window.location);
    url.searchParams.set('tab', tabKey);
    window.location = url;
}
</script> 