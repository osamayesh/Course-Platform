@props([
    'items' => [],
    'defaultOpen' => 0,
    'class' => ''
])

<div {{ $attributes->merge(['class' => 'space-y-6 ' . $class]) }}>
    @foreach($items as $index => $item)
        <div class="border-b border-gray-200 pb-6">
            <button 
                class="w-full flex items-start text-left accordion-trigger"
                onclick="toggleAccordion({{ $index }})"
                data-index="{{ $index }}"
            >
                <div class="flex">
                    <div class="w-[41px] h-[41px] flex items-center justify-center">
                        <svg class="h-6 w-6 accordion-icon {{ $index === $defaultOpen ? 'text-[#f98149] rotate-45' : '' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                    </div>
                    <h3 class="text-[26px] font-medium ml-6 accordion-title {{ $index === $defaultOpen ? 'text-[#f98149] font-semibold' : 'text-black' }}">
                        {{ $item['question'] }}
                    </h3>
                </div>
            </button>
            <div class="accordion-content ml-[87px] text-[22px] opacity-60 leading-7 tracking-[0.5px] {{ $index === $defaultOpen ? '' : 'hidden' }}">
                {{ $item['answer'] }}
            </div>
        </div>
    @endforeach
</div>

<script>
function toggleAccordion(index) {
    const content = document.querySelectorAll('.accordion-content')[index];
    const icon = document.querySelectorAll('.accordion-icon')[index];
    const title = document.querySelectorAll('.accordion-title')[index];
    
    // Close all other accordions
    document.querySelectorAll('.accordion-content').forEach((item, i) => {
        if (i !== index) {
            item.classList.add('hidden');
            document.querySelectorAll('.accordion-icon')[i].classList.remove('text-[#f98149]', 'rotate-45');
            document.querySelectorAll('.accordion-title')[i].classList.remove('text-[#f98149]', 'font-semibold');
            document.querySelectorAll('.accordion-title')[i].classList.add('text-black');
        }
    });
    
    // Toggle current accordion
    content.classList.toggle('hidden');
    icon.classList.toggle('text-[#f98149]');
    icon.classList.toggle('rotate-45');
    
    if (content.classList.contains('hidden')) {
        title.classList.remove('text-[#f98149]', 'font-semibold');
        title.classList.add('text-black');
    } else {
        title.classList.add('text-[#f98149]', 'font-semibold');
        title.classList.remove('text-black');
    }
}
</script> 