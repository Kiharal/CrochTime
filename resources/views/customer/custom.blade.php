<x-layout>
    <x-slot name="nav">
        <x-nav-block>
            
            <x-nav-link href="{{ route('launch') }}">Varierty</x-nav-link>   
            
        </x-nav-block>
    </x-slot>
    <div class="container">
        <x-form action=" {{ route('custom.create.store', $user) }} " method="POST" enctype="multipart/form-data">
            
            <div>
                <x-form_element errors="image">
                    <x-form-label for="image">Item Image</x-form-label>
                    <x-form-image-in :value="old('image')"></x-form-image-in>
                    
                </x-form_element>
                <x-form_element errors="'item_name">
                    <x-form-label for="item_name">Item Name</x-form-label>
                    <x-form-input :value="old('item_name')" id="item_name" type="text" name="item_name" ></x-form-input>

                </x-form_element>
                
                <x-form_element errors="colours">
                    <x-form-label for="colour-trigger">Select colours</x-form-label>

                    <details class="relative mt-2" id="colour-dropdown">
                        <summary id="colour-trigger"
                                 class="flex cursor-pointer list-none items-center justify-between rounded-md bg-white px-3 py-2 text-sm
                                        outline-1 -outline-offset-1 outline-gray-300 [&::-webkit-details-marker]:hidden">
                            <span><span id="colour-count">0</span> / 10 selected</span>
                            <span aria-hidden="true">▾</span>
                        </summary>
                    
                        <div class="absolute left-0 right-0 z-20 mt-1 max-h-72 overflow-y-auto rounded-md border bg-white p-2 shadow-lg">
                            <div class="grid grid-cols-1 gap-2 sm:grid-cols-2">
                                @foreach ($colours as $colour)
                                    <x-form-input size="checkbox" :colour="$colour"
                                                     :checked="in_array($colour->id, old('colours', []))" />
                                @endforeach
                            </div>
                        </div>
                    </details>
                </x-form_element>
                <x-form_element>
                <details class="relative mt-2" id="category">
                        <summary 
                                 class="flex cursor-pointer list-none items-center justify-between rounded-md bg-white px-3 py-2 text-sm
                                        outline-1 -outline-offset-1 outline-gray-300 [&::-webkit-details-marker]:hidden">
                            <span id="category_type">Category</span>
                            <span class="" id="category_prices"></span>
                            <span aria-hidden="true">▾</span>
                        </summary>
                    
                        <div class="absolute left-0 right-0 z-20 mt-1 max-h-72 overflow-y-auto rounded-md border bg-white p-2 shadow-lg">
                            <div class="grid grid-cols-1 gap-2 sm:grid-cols-2">
                                @foreach ($categories as $category)
                                    <x-form-input size="radio" :category="$category"
                                    />
                                @endforeach
                            </div>
                        </div>
                        <div>
                            <!--Show category price range change per category-->
                            <!--Show dimensions as per the category-->
                        </div>
                    </details>
                </x-form_element>

                <x-form_element errors="qty">
                    <x-form-label for="qty">Quantity</x-form-label>
                    <x-form-input :value="old('qty')" id="qty" name="qty" size="number"></x-form-input>
                </x-form_element>

                <x-form_element errors="description">
                    <x-form-label for="description">Description</x-form-label>
                    <!-- JS for required -->
                    <x-form-input :value="old('description')" size="textarea" id="description" type="description" name="description" ></x-form-input>
                    
                </x-form_element>
            </div>
        </div>
        <div class="mt-6 flex items-center justify-center gap-x-6">
            <a href="{{ route('launch') }}" class="text-sm/6 font-semibold text-gray-900">Return</a>
            <button type="submit" class="rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-xs hover:bg-indigo-500 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                Make request</button>
        </div>
        </x-form>
    </div>
    
</x-layout>
