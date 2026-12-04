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
                <th class="justify-self-start">Order ID</th>
                <th>Order Status</th>
                <th>Due date</th>
                <th>Work remaining</th>
            </tr>
       </thead>
       <tbody class="block">
           @foreach ($tasks as $task)
           <tr class="grid grid-cols-1 lg:grid-cols-5 border-t 
            border-gray-200 place-items-center gap-x-5 py-0">
                <td class="group relative justify-self-start hover:cursor-pointer">
                    <span class="font-semibold underline">O{{ $task->order_id }}CR{{ $task->cart_item_id }}</span>
                    @php
                        $percent = 0;
                        if($task->total_time == 0 || $task->work_remaining == $task->total_time){
                            $percent = 0;
                        }
                        else{
                            $percent = ($task->work_remaining - $task->total_time) * 100 / $task->total_time;
                        }
                    @endphp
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
                                <div>
                                    <p class="relative z-10 mt-3 rounded-full bg-green-500 px-2 py-1.5 text-white
                                     font-medium text-gray-600 hover:bg-green-700 inline-block">
                                    completed: {{ $percent }}%</p>
                                </div>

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
               <td>
                   <x-task-status status="{{ $task->Status }}">{{$task->Status}}</x-task-status>
               </td>
               <td >{{$task->due_date}}</td>
               <td >{{ $task->work_remaining }}/{{ $task->total_time }}</td>
               <x-form-completed-button id="completed_task"
                href="{{ route('completed.task', $task->id) }}"/>
           </tr>
           @endforeach
           
       </tbody>
    </x-table-block>
</x-layout>