<x-layout>
    <x-slot name="nav">
        <x-nav-block class="nav-block">
                <x-nav-link href="#">Check yarn</x-nav-link>
                <x-nav-link href="#">Check sent orders</x-nav-link>
                <x-nav-link href=" {{ route('item.create') }} ">Add new Item</x-nav-link>
                <form action="{{ route('setTable') }}" method="GET" class="create">
                    <button >Set working time</button>
                </form>
        </x-nav-block>
    </x-slot>
    <x-table-block>
       <thead class="block">
            <tr class="grid place-items-center px-5 py-4 shadow-md rounded-t-lg bg-orange-200 gap-x-10
             grid-cols-1 lg:grid-cols-5">
                <th class="justify-self-start">CART ID</th>
                <th>QTY</th>
                <th>Due date</th>
                <th>Total Price</th>
                
            </tr>
       </thead>
       <tbody class="block">
           @foreach ($carts as $cart)
           <tr class="grid grid-cols-1 lg:grid-cols-5 border-t 
            border-gray-200 place-items-center gap-x-5 py-0">
                <td class="group relative justify-self-start hover:cursor-pointer">
                    <span class="font-semibold underline">O{{ $cart->id }}</span>
                    
                </td>
               <td>
                   {{ $cart->cart_item_sum_quantity }}
               </td>
               <td >{{$cart->due_date}}</td>
               @if($cart->order_id)
               <td>{{ $cart->subtotal }}</td>
               <x-form-completed-button id="completed_task"
                href="{{ route('owner.to.customer', $cart->id) }}" active="Accept"/>
                @else
                <td class="not_started">Undefined</td>
                <x-form-completed-button
                 href="{{ route('owner.cart', $cart->id) }}" active="Set price"/>
               @endif
           </tr>
           @endforeach
           
       </tbody>
    </x-table-block>
</x-layout>