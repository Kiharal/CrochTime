<x-layout>
    <x-slot name="nav">
        <x-owner-nav />
    </x-slot>
    <x-table-block>
       <thead class="block">
            <tr class="grid place-items-center px-5 py-4 shadow-md rounded-t-lg bg-orange-200 gap-x-10
             grid-cols-1 lg:grid-cols-6">
                <th class="justify-self-start">CART ID</th>
                <th>QTY</th>
                <th>Due date</th>
                <th>Total Price</th>
                
            </tr>
       </thead>
       <tbody class="block">
           @foreach ($carts as $cart)
           <tr class="grid grid-cols-1 lg:grid-cols-6 border-t 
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
               <div class="grid grid-cols-2">
                   <x-form-completed-button id="completed_task" class="inline-block"
                    href="{{ route('owner.to.customer',[ $cart->id, $cart->customer_id, $cart->order_id]) }}" active="Accept"/>
                    <x-form-completed-button class="inline-block"
                     href="{{ route('owner.cart', $cart->id) }}" active="Reset price"/>
               </div>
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