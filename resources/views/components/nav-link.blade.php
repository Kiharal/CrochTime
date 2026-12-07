@props(['active' => false])
<li class="nav-items">
    <a {{ $attributes->merge(['class' => $active ? 'underline text-orange-500 p-10 m-auto text-center': 'text white p-10 m-auto text-center']) }}>
            {{ $slot }}
    </a>
</li>