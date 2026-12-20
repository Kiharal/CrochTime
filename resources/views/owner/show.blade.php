<x-layout>
  <div>
    
    <x-slot:nav>
      <x-customer-nav href="{{ route('launch') }}" class="hover:cursor-pointer">
        <x-customer-button 
            class="z-10 rounded-full bg-teal-950 px-1.5 py-3
            m-5 text-white hover:bg-yellow-400 hover:text-teal-950 hover:cursor-pointer"
            href="{{ route('custom.create.order', $user) }}">
            <x-bi-shop class="h-6 w-6 inline"/>
            <p class="text-xs text-wrap w-[5nch] inline">CUSTOM ORDER</p>
        </x-customer-button>
      </x-customer-nav>
    </x-slot:nav>
    
    
        <!-- Determine what is in customer nav block -->
        <!-- Must have a cart to redirect to current orders -->
        @php
            $counter = 1 ;
            $cart_id = 1; 
            $banner = !filter_var($user->banner, FILTER_VALIDATE_URL) ?   asset('storage/' . $user->banner) :  $user->banner;
        
        @endphp
        
        <x-slot:banner>
          <div class="w-full aspect-[3/1] sm:aspect-[4/1]
     lg:aspect-[6/1] max-h-80 overflow-hidden bg-gray-200 dark:bg-neutral-800 shadow-md shadow-sky-950/60">
            <img src="{{ $banner }}" class="object-center object-cover w-full h-full">
          </div>
        </x-slot:banner>
        <x-customer-button 
            class="z-10 rounded-full bg-teal-950 px-1.5 py-3
            m-5 mt-10 text-white hover:bg-yellow-400 hover:text-teal-950 hover:cursor-pointer"
            href="{{ route('custom.create.order', $user) }}">
            <x-bi-shop class="h-6 w-6 inline"/>
            <p class="text-xs text-wrap w-[5nch] inline">CUSTOM ORDER</p>
        </x-customer-button>
    <div class="bg-white">

    
    <div class="mx-auto grid max-w-2xl grid-cols-1 gap-x-8 gap-y-16 border-t border-gray-200 pt-10  sm:pt-16 lg:mx-0 lg:max-w-none lg:grid-cols-2">
      @foreach ($items as $item)
        <article class="flex max-w-xl border-r border-b border-gray-300 m-10 flex-col items-start justify-between" data-item="{{ $item }}">
        <div class="flex items-center gap-x-4 text-xs">
          <time datetime="2020-03-16" class="text-gray-500">{{ $item->created_at->format('d M, Y') }}</time>
          <a href="#" class="relative z-10 rounded-full bg-gray-50 px-3 py-1.5 font-medium text-gray-600 hover:bg-gray-100">{{ $user->name }}</a>
        </div>
        <div class="group relative grow flex lg:grid-cols-2">
          <div class="relative m-5  w-full  inset-0">
            @if(!filter_var($item->image_path, FILTER_VALIDATE_URL))
            <!-- View organic customer images, MADE BY MAN -->
            <img src="{{ asset('storage/' . $item->image_path) }}" alt="le_gone"
            class="h-50 mx-auto object-contain"
            >
            @else
            <!--To check if the image is from unsplash-->
              <img src="{{ $item->image_path }}" alt="{{ $item->image_path }}"
              class="h-50 mx-auto object-contain"              
              >
            @endif
            
          </div>
          <div class="text-wrap w-100">
            <h3 class="mt-3 text-lg/6 font-semibold text-gray-900 group-hover:text-gray-600">
              <a href="{{ route('item.show', $item) }}">
                <span class="absolute inset-0"></span>
                {{ $item->item_name }}
              </a>
            </h3>
            <p class="mt-5 line-clamp-3 text-sm/6 text-gray-600">{{ $item->description }}</p>
          </div>
        </div>
        <div class="relative mt-8 flex items-center gap-x-4 justify-self-end">
          @if(!filter_var($user->avatar, FILTER_VALIDATE_URL))
            <img src="{{ asset('storage/' . $user->avatar) }}">
          @else
            <img src="{{ $user->avatar }}" class="rounded-full w-5 h-5 object-fit" />
          @endif
          <div class="text-sm/6">
            <p class="font-semibold text-gray-900">
              <a href="#">
                <span class="absolute inset-0"></span>
                {{ $user->username }}
              </a>
            </p>
            <p class="text-gray-600">{{ $user->role }}</p>
          </div>
        </div>
        <div class="flex items-center gap-x-2 text-s">
          <!--Should be a heart shape, change to red when liked, tied to customer and owner-->
          <x-customer-button>Like</x-customer-button>
          <x-customer-button>Reviews</x-customer-button>
          <x-customer-button class="w-62 inline">

              <button
                class="inline p-2 hover:bg-red-500 rounded-full"
                id="removed"
                data-url="{{ route('cart.remove') }}"
                data-item="{{ $item->id }}">
                  
                  <!-- Minus sign -->
                  <x-heroicon-o-minus-circle class="inline w-6 h-6"/>

              </button>
            <p class="inline">Add to cart</p>
            <p class="inline p-3 text-white rounded-full" id="item_count"></p>

            <button 
              class="inline p-2 hover:bg-green-500 hover:text-white rounded-full"
              id="added"
              data-url="{{ route('cart.add') }}"
              data-item="{{ $item->id }}">
                <x-heroicon-o-plus-circle class="inline w-6 h-6"/>
            </button>
            
          </x-customer-button>
          <!-- with plus image ahead -->
        </div>
      </article>
      @endforeach
      
    </div>
    <!-- Displayed only when data is added in the hidden list below -->
    <x-customer-button id="checkout"
    class="sticky bottom-20 bg-green-700 text-white flex justify-center" 
    href="{{ route('cart.show') }}">
      Checkout
    </x-customer-button>
  </div>
</x-layout>