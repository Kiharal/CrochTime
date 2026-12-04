<x-layout>
    <x-slot name="nav">
        <x-nav-block class="nav-block">
        </x-nav-block>
    </x-slot>
    <x-table-block>
        <thead class="block">
            <tr class="md:flex items-center gap-x-5 px-5 py-4 shadow-md rounded-t-lg bg-orange-200">
                <th class="flex-[2] min-w-0 text-left">Item Data</th>
                <th class="flex-1 min-w-0 text-center">QTY</th>
                <th class="flex-1 min-w-0 text-center">Due Date</th>
                <th class="flex-1 min-w-0 text-center">Price per Item</th>
            </tr>
        </thead>

        <tbody class="block">
            @foreach ($items as $item)
                @php
                    $imageSrc = filter_var($item->image_path, FILTER_VALIDATE_URL)
                        ? $item->image_path
                        : asset('storage/' . $item->image_path);
                @endphp

                <tr class="flex flex-col gap-y-1 border-t border-gray-200 bg-white px-5 py-2 text-sm text-gray-700 md:flex-row md:items-start md:gap-x-5">

                    {{-- Column 1: Item Data (expandable, stays inside the row) --}}
                    <td class="w-full min-w-0 md:w-auto md:flex-[2]">
                        <input
                            type="checkbox"
                            id="item-details-{{ $item->id }}"
                            aria-label="Toggle item details"
                            class="peer m-0 h-0 w-0 appearance-none opacity-0">

                        <label
                            for="item-details-{{ $item->id }}"
                            class="flex min-h-[3rem] cursor-pointer select-none items-center gap-2 rounded-md font-medium text-gray-700 transition-colors hover:text-orange-600 peer-focus-visible:ring-2 peer-focus-visible:ring-orange-400 peer-checked:[&_svg]:rotate-180">
                            <svg class="h-4 w-4 shrink-0 transition-transform duration-300"
                                 xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                 stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                            </svg>
                            <span>View item details</span>
                        </label>

                        {{-- Expandable panel: animates height from 0 to content height --}}
                        <div class="grid grid-rows-[0fr] transition-[grid-template-rows] duration-300 ease-in-out peer-checked:grid-rows-[1fr]">
                            <div class="min-h-0 overflow-hidden">
                                <div class="flex flex-col gap-3 pb-3 pt-1">
                                    <img
                                        src="{{ $imageSrc }}"
                                        alt=""
                                        class="h-40 w-full rounded-md bg-gray-50 object-contain sm:h-48">

                                    <div class="flex flex-wrap items-center gap-3">
                                        <span class="inline-block whitespace-nowrap rounded-full bg-green-500 px-3 py-1.5 font-medium text-white hover:bg-green-700">
                                            Qty: {{ $item->quantity }}
                                        </span>
                                        <span class="inline-block whitespace-nowrap rounded-full bg-green-500 px-3 py-1.5 font-medium text-white hover:bg-green-700">
                                            Price: {{ $item->price }}
                                        </span>
                                    </div>

                                    <div class="min-w-0">
                                        <h4 class="text-xs font-semibold uppercase tracking-wide text-gray-500">Description</h4>
                                        <p class="mt-1 whitespace-pre-line break-words text-gray-600">
                                            {{ $item->description ?: 'No description provided.' }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </td>

                    {{-- Column 2: QTY --}}
                    <td class="flex w-full min-w-0 items-center justify-between gap-3 md:min-h-[3rem] md:w-auto md:flex-1 md:justify-center">
                        <span class="text-xs font-semibold uppercase text-gray-500 md:hidden">QTY</span>
                        <span>{{ $item->quantity }}</span>
                    </td>

                    {{-- Column 3: Due Date --}}
                    <td class="flex w-full min-w-0 items-center justify-between gap-3 md:min-h-[3rem] md:w-auto md:flex-1 md:justify-center">
                        <span class="text-xs font-semibold uppercase text-gray-500 md:hidden">Due Date</span>
                        <span>{{ $item->due_date }}</span>
                    </td>

                    {{-- Column 4: Price per Item --}}
                    <td class="flex w-full min-w-0 items-center justify-between gap-3 md:min-h-[3rem] md:w-auto md:flex-1 md:justify-center">
                        <span class="text-xs font-semibold uppercase text-gray-500 md:hidden">Price per Item</span>
                        <form
                            class="w-1/2 min-w-0 md:w-full"
                            action="{{ route('owner.orders.store', $item->id) }}"
                            method="POST">
                            @csrf
                            <input
                                type="number"
                                name="price"
                                step="0.01"
                                min="0"
                                placeholder="0.00"
                                aria-label="Price per item"
                                class="w-full rounded-md border border-gray-300 px-3 py-1.5 text-sm focus:border-orange-400 focus:outline-none focus:ring-1 focus:ring-orange-400">
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </x-table-block>
</x-layout>