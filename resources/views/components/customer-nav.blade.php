
<x-nav-block :nav="true">
    <div class="right-0 items-center inline-block absolute p-5 ">
        <a {{ $attributes->merge([
            'class'=>'p-0',
            'href'=>route('launch')]) }}>
            <img src="{{ asset('banners/welcome.jpg') }}" class="md:h-15 h-10 object-contain inline-block mx-auto">
        </a>
        {{ $slot }}
        @guest('customer')
            <x-customer-button 
            class="bg-orange-900 text-yellow-600 text-bold px-5 py-4 amber hover:text-white"
            href="{{ route('customer.register') }}">sign up</x-customer-button>
            <x-customer-button 
            class="bg-orange-900 text-yellow-600 text-bold px-5 py-4 amber hover:text-white"
            href="{{ route('customer.login') }}">login</x-customer-button>
        @endguest

        @auth('customer')
        <form method="POST" 
            action="{{ route('customer.logout') }}"
            class="p-0 inline-block "
        >
            @csrf
            <button class="p-16 z-10 text-s rounded-full bg-orange-900 text-yellow-600 text-bold px-5 py-4 amber hover:text-white hover:cursor-pointer"
                type="submit">logout</button>
        </form>
        @endauth

    </div>
</x-nav-block>