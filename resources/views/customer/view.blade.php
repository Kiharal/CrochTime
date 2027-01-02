<x-layout>
  
  <x-slot:nav>
      <x-customer-nav></x-customer-nav>
  </x-slot:nav>
    
        <!-- Determine what is in customer nav block -->
        <!-- Must have a cart to redirect to current orders -->
  <x-feed-pages :items="$items" />
    
</x-layout>