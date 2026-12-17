<x-layout>
    <x-slot name="nav">
        <x-owner-nav />
    </x-slot>
    <x-table-block>
       <thead class="block">
            <tr class="grid place-items-center px-5 py-4 shadow-md rounded-t-lg bg-orange-200 gap-x-10
             grid-cols-1 lg:grid-cols-4">
                <th class="justify-self-start">Order ID</th>
                <th>Due date</th>
                <th>Order Status</th>
                
            </tr>
       </thead>
       <tbody class="block">
           @foreach ($tasks as $task)
           <tr class="grid grid-cols-1 lg:grid-cols-4 border-t 
            border-gray-200 place-items-center gap-x-5 py-0">
                <td class="group relative justify-self-start hover:cursor-pointer">
                    <span class="font-semibold underline">O{{ $task->order_id }}CR{{ $task->cart_item_id }}</span>
                    
                    <div class="invisible absolute left-0 top-full z-50 w-150 p-0 opacity-0 
                     transition-all duration-200 ease-in-out grid grid-cols-2 bg-white mb-1
                     text-sm rounded-lg group-hover:visible group-hover:opacity-100">
                        <div class="max-h-80 overflow-y-auto scrollbar-none  border border-gray-200
                                    px-4 py-2 text-left shadow-xl">
                            <h4 class="font-semibold text-gray-900">{{ $task->item_name }}</h4>
                            @if (filter_var($task->image_path, FILTER_VALIDATE_URL) )
                            
                                <img 
                                    src="{{ $task->image_path }}" 
                                    alt=""
                                    class="h-40 w-full rounded-md object-contain">
                            @else
                                <img 
                                    src="{{ asset('storage/' . $task->image_path) }}" 
                                    alt=""
                                    class="h-40 w-full rounded-md object-contain">
                            
                            @endif
                            <div class="grid grid-rows-2 py-3">
                                
                                <div class="grid grid-cols-2 py-3">
                                    <p class="relative z-10 rounded-full bg-green-500 px-3 py-1.5 w-[70%]
                                     font-medium text-gray-600 hover:bg-green-700 inline-block text-white">
                                    Qty: {{ $task->quantity }}</p>
                                    <p class="relative z-10 rounded-full bg-green-500 px-1 pt-1.5 text-white
                                     font-medium text-gray-600 hover:bg-green-700 inline-block">
                                    Price: {{ $task->price }}</p>
                                </div>
                            </div>
                            
                           
                        </div>
                        <div class="px-1.5 py-3 bg-gray-100">
                             <p class="text-sm text-left leading-relaxed block max-h-60
                              overflow-y-auto scrollbar-none">
                                {{ $task->description }}
                            </p>
                        </div>
                    </div>
                </td>
                <td >{{$task->due_date}}</td>
               <td>
                @if($task->Status == 'completed')
                   <x-task-status status="not started">Unpacked</x-task-status>
                   <x-form-completed-button id="completed_task" active="packed"
                    href="{{ route('packed.task', $task->id) }}"/>
                @else
                    <x-task-status status="{{ $task->Status}}">{{$task->Status}}</x-task-status>
                    <td class="bg-green-700 text-white p-2">READY TO BE SHIPPED</td>
                @endif
               </td>
           </tr>
           @endforeach
           
       </tbody>
    </x-table-block>
</x-layout>