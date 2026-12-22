@props(['active' => false, 'icon', 'label', 'button' => false])

<li @class(['md:ml-auto' => $button])>
    <a title="{{ $label }}"
       aria-label="{{ $label }}"
       aria-current="{{ $active ? 'page' : 'false' }}"
       {{ $attributes->class([
            'flex items-center justify-center rounded-full p-3 transition-colors hover:bg-blue-700 md:px-4 md:py-2',
            'text-yellow-50' => ! $active,
            'bg-blue-900 text-orange-400 md:bg-transparent md:underline md:underline-offset-4' => $active,
            'md:bg-blue-500 md:font-bold md:text-white' => $button,
       ]) }}>
        @svg($icon, 'h-6 w-6 shrink-0 md:hidden')
        <span class="sr-only md:not-sr-only">{{ $label }}</span>
    </a>
</li>