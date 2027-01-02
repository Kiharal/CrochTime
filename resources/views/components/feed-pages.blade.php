@props(['items' => null, 'user' => null, 'customOrder' => false])
<div>
@if ($customOrder)
  <x-customer-button 
    class="z-10 rounded-full bg-teal-950 px-1.5 py-3
    m-5 text-white hover:bg-yellow-400 hover:text-teal-950 hover:cursor-pointer"
    href="{{ route('custom.create.order', $user) }}">
      <x-bi-shop class="h-6 w-6 inline"/>
      <p class="text-xs text-wrap w-[5nch] inline">CUSTOM ORDER</p>
  </x-customer-button>
@endif
@php
        $counter = 1 ;
        $cart_id = 1;    
@endphp
  <div class="bg-white py-24 sm:py-32 ">

    @if (session('success'))
      <div class="alert alert-success bg-green-700 text-white w-100% items-center ">
        <p>{{ session('success') }}</p>
      </div>
    
    @elseif(session('error'))
      <div class="alert alert-error bg-red-700 text-white w-100% items-center ">
        <p>{{ session('error') }}</p>
      </div>
    
    @endif

  <div class="mx-auto grid max-w-2xl grid-cols-1 gap-x-8 gap-y-16 border-t border-gray-200 lg:mx-0 lg:max-w-none lg:grid-cols-2">
    @foreach ($items as $item)
      <article class="flex min-w-0 max-w-xl flex-col items-start justify-between border-r border-b border-gray-300 mx-4 p-3 sm:m-10 sm:p-0" data-item="{{ $item }}">
  <div class="flex flex-wrap items-center gap-x-4 gap-y-2 text-xs">
    <time datetime="{{ $item->created_at->toDateString() }}" class="text-gray-500">{{ $item->created_at->format('d M, Y') }}</time>
    <a href="{{ route('owner.show', $item->username) }}" class="relative z-10 rounded-full bg-gray-50 px-3 py-1.5 font-medium text-gray-600 hover:bg-gray-100">{{ $item->name }}</a>
  </div>

  <!-- Stacked on phones, side by side from sm up -->
  <div class="group relative flex w-full grow flex-col sm:flex-row">
    <div class="w-full py-4 sm:w-1/2 sm:p-5">
      <img
        src="{{ filter_var($item->image_path, FILTER_VALIDATE_URL) ? $item->image_path : asset('storage/' . $item->image_path) }}"
        alt="{{ $item->item_name }}"
        class="mx-auto h-50 w-full object-contain">
    </div>

    <div class="w-full min-w-0 sm:flex-1">
      <h3 class="mt-3 text-lg/6 font-semibold text-gray-900 group-hover:text-gray-600">
        <a href="{{ route('item.show', $item) }}">
          <span class="absolute inset-0"></span>
          {{ $item->item_name }}
        </a>
      </h3>
      <p class="mt-3 line-clamp-3 break-words text-sm/6 text-gray-600 sm:mt-5">{{ $item->description }}</p>
    </div>
  </div>

  <div class="relative mt-4 flex items-center gap-x-4 sm:mt-8">
    @if(!filter_var($item->avatar, FILTER_VALIDATE_URL))
    <img src="{{ asset('storage/' . $item->avatar) }}" alt="" class="h-10 w-10 shrink-0 rounded-full object-cover">
    @else
    <img src="{{ $item->avatar }}" alt="" class="h-10 w-10 shrink-0 rounded-full object-cover">
    @endif
    <div class="text-sm/6">
      <p class="font-semibold text-gray-900">
        <a href="{{ route('owner.show', $item->username) }}">
          <span class="absolute inset-0"></span>
          {{ $item->username }}
        </a>
      </p>
      <p class="text-gray-600">{{ $item->role }}</p>
      <p class="text-xl font-semibold text-green-900">Ksh{{ number_format($item->price) }}</p>
    </div>
  </div>

  <div class="mt-3 flex w-full flex-wrap items-center gap-2">
    <x-customer-button
      id="likeBtn"
      aria-pressed="{{ $item->liked ? 'true' : 'false' }}"
      class="hover:bg-rose-200! hover:text-red-500! text-gray-300! aria-pressed:text-rose-300!"
      data-url="{{ route('like.item', $item) }}">
      <x-bi-heart-fill class="inline h-6 w-6"/>
      <p id="like_count" class="inline">{{ $item->likers_count }}</p>
    </x-customer-button>

    <x-customer-button>Reviews</x-customer-button>

    <x-customer-button class="inline w-full sm:w-62">
      <button class="inline rounded-full p-2 hover:bg-red-500" id="removed"
        data-url="{{ route('cart.remove') }}" data-item="{{ $item->id }}">
        <x-heroicon-o-minus-circle class="inline h-6 w-6"/>
      </button>
      <p class="inline">Add to cart</p>
      <p class="inline rounded-full p-3 text-white {{ session()->has("cart.{$item->id}") ? 'bg-yellow-600' : '' }}" id="item_count">{{ session("cart.{$item->id}.qty") }}</p>
      <button class="inline rounded-full p-2 hover:bg-green-500 hover:text-white" id="added"
        data-url="{{ route('cart.add') }}" data-item="{{ $item->id }}">
        <x-heroicon-o-plus-circle class="inline h-6 w-6"/>
      </button>
    </x-customer-button>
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