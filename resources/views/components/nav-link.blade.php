@props(['active' => false])
<li class="nav-items p-0">
    <a {{ $attributes->merge(['class' => $active ? 'underline text-orange-500 ': 'text white']) }}>
            {{ $slot }}
    </a>
</li>