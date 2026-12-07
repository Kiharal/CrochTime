<x-layout>
    <x-slot name="nav">
        
    </x-slot>
    <article class="items-center p-50 ">        
        <dialog id="item-dialog" 
        class="border border-black m-auto
         max-h-300 grid grid-cols-2 max-w-250 p-0 rounded-3xl scrollbar-none">
    
            <div class="block grid grid-cols-1 my-1.5 p-0 bg-gray-100">
                
                <div class="block text-s font-serif rounded-xl py-1.5 px-3 max-h-200 overflow-y-scroll scrollbar-none min-h-50">
                    <!-- Hide scrollbar-->
                    <p class="">{{ $item->description }}</p>
                </div>
                
                <div class="block grid grid-cols-2 h-15 top-0 bg-gray-200 place-items-center">
                    <a 
                    class="text-s rounded-full bg-gray-50 px-3 py-1.5 font-medium m-5 
                        text-gray-600 hover:text-white hover:cursor-pointer hover:bg-amber-950 ">
                    <!--If current customer liked then should be red else it is clear-->
                        <x-heroicon-o-heart class="inline h-6 w-6"></x-heroicon-o-heart>
                    </a>
                    <a
                    class="text-s rounded-full bg-gray-50 px-3 py-1.5 font-medium m-5 
                        text-gray-600 hover:text-white hover:cursor-pointer hover:bg-yellow-700 place-items-center">
                        <x-heroicon-o-chat-bubble-oval-left class="inline h-6 w-6"></x-heroicon-o-chat-bubble-oval-left>
                    </a>
                    <!-- method should point to the specific customerController for making orders?or order controller depends on you bruv -->
    
                </div> 
                <div>
                <!--Le comments-->
                </div>          
                
            </div>
            <div class=" border-l-2 border-gray-500 place-items-center p-0 block grid grid-cols-1">
                <a
                href="{{ route('launch') }}"
                class="top-0 left 0 text-red-900 font-bold bg-red-200 m-5 px-3 py-1.5 rounded-full sticky z-10 hover:cursor-pointer hover:font-medium hover:bg-amber-950 hover:text-white">
                    Close
                </a>
                
                <div class="p-3">
                    @if (filter_var($item->image_path, FILTER_VALIDATE_URL))
                        <img src="{{ $item->image_path }}"
                        class="max-w-100 rounded-xl object-contain">
                    @else
                        <img src="{{ asset('storage/' . $item->image_path) }}"
                        class="max-w-100 rounded-xl object-contain">
                    @endif
                </div>
                <div 
                class="block z-10 px-3 py-1.5 rounded-full font-medium m-5 text-gray-600 hover:bg-teal-950 hover:text-white hover:cursor-pointer">
    
                    <button
                      class="inline p-2 hover:bg-amber-950 rounded-full"
                      id="removed"
                      data-url="{{ route('cart.remove') }}"
                      data-item="{{ $item->id }}">
    
                        <!-- Minus sign -->
                        <x-heroicon-o-minus-circle class="inline w-6 h-6"/>
    
                    </button>
                    <p class="inline"> Add to cart</p>
                    @if (session()->has("cart.{$item->id}"))
                      <p class="inline bg-yellow-600 p-3 text-white rounded-full" id="item_count">
                        {{ json_encode(session("cart.{$item->id}.qty")) }}
                      </p>
                    @else
                      <p class="inline p-3 text-white rounded-full" id="item_count"></p>
                    @endif
    
                    <button 
                      class="inline p-2 hover:bg-green-500 hover:text-white rounded-full"
                      id="added"
                      data-url="{{ route('cart.add') }}"
                      data-item="{{ $item->id }}">
                        <x-heroicon-o-plus-circle class="inline w-6 h-6"/>
                    </button>
                
                </div>
            </div>
            
            <!-- Displayed only when data is added in the hidden list below -->
            <x-customer-button id="checkout"
            class="sticky bottom-0 bg-green-700 z-50  hover:cursor-pointer text-white flex justify-center" 
            href="{{ route('cart.show') }}">
              Checkout
            </x-customer-button>
        </dialog>        
    </article>
</x-layout>
