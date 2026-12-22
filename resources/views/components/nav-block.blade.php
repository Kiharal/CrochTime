@props(['nav' => false])
@if($nav)

<nav {{  $attributes->class([
    'w-100% h-15 bg-teal-950',
    'md:sticky md:h-20 md:inset-x-0 md:top-0 md:bottom-auto md:rounded-none md:px-4 md:shadow-none'
    ]) }} >
    <ul class="nav-container">
        {{ $slot }}
    </ul>
</nav>
@else
<nav {{ $attributes->class([
    // phone: floating pill at the bottom
    'fixed inset-x-4 bottom-4 z-50 rounded-full bg-[#0b132b] p-2 shadow-lg',
    // md+: sticky full-width bar at the top
    'md:sticky md:inset-x-0 md:top-0 md:bottom-auto md:rounded-none md:bg-teal-950 md:px-4 md:shadow-none',
]) }}>
    <ul class="flex items-center justify-around md:justify-start md:gap-2">
        {{ $slot }}
    </ul>
</nav>
@endif