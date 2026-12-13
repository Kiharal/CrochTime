@props(['active' => false])
<li class="nav-items text-lg p-0 inline-block hover:bg-blue-600 hover:cursor-pointer font-sans h-15 max-w-100 items-center">
    <a {{ $attributes->merge(['class' => $active ? 'underline text-orange-500 p-10 pt-20 pb-5 m-auto text-center': 'text white p-10 m-auto text-center']) }}>
            {{ $slot }}
    </a>
</li>