<x-nav-block>
    <x-nav-link :active="request()->routeIs('task.index')" href="{{ route('task.index') }}"
                icon="heroicon-o-home" label="Home" />

    <x-nav-link :active="request()->routeIs('show.requests')" href="{{ route('show.requests') }}"
                icon="heroicon-o-building-storefront" label="Check Requests" />

    <x-nav-link :active="request()->routeIs('item.create')" href="{{ route('item.create') }}"
                icon="heroicon-o-plus" label="Add new Item" />

    <x-nav-link :active="request()->routeIs('task.index.completed')" href="{{ route('task.index.completed') }}"
                icon="heroicon-o-shopping-cart" label="Complete orders" />

    <x-nav-link :button="true" :active="request()->routeIs('setTable')" href="{{ route('setTable') }}"
                icon="heroicon-o-calendar" label="Set working time" />
</x-nav-block>