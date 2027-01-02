<x-layout>
    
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
        $banner = !filter_var($user->banner, FILTER_VALIDATE_URL) ?   asset('storage/' . $user->banner) :  $user->banner;
  @endphp
  <x-slot:banner>
    <div class="w-full aspect-[3/1] sm:aspect-[4/1]
      lg:aspect-[6/1] max-h-80 overflow-hidden bg-gray-200 dark:bg-neutral-800 shadow-md shadow-sky-950/60">
      <img src="{{ $banner }}" class="object-center object-cover w-full h-full">
    </div>
  </x-slot:banner>
  
<x-feed-pages :items="$items" :user="$user" :customOrder="true"/>
</x-layout>