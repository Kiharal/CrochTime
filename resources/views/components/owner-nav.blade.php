<x-nav-block class="nav-block">
        <x-nav-link :active="request()->routeIs('task.index')" href="{{ route('task.index') }}">Home</x-nav-link>
        <x-nav-link :active="request()->routeIs('show.requests')" href="{{ route('show.requests') }}">Check Requests</x-nav-link>
        <x-nav-link href=" {{ route('item.create') }} ">Add new Item</x-nav-link>
        <x-nav-link :active="request()->routeIs('task.index.completed')" href=" {{ route('task.index.completed') }} ">Completed orders</x-nav-link>
        <form action="{{ route('setTable') }}" method="GET" class="create">
            <button >Set working time</button>
        </form>
</x-nav-block>