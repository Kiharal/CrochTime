<?php

namespace App\Http\Controllers;


use App\Models\Cart;
use App\Models\Cart_Item;
use App\Models\category;
use App\Models\Order;
use App\Models\Task;
use DateTime;
use DateInterval;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use function Laravel\Prompts\select;

class OrderController extends Controller
{
    public function acceptCustom(Request $request, $id){
        $cart_item = Cart::findOrFail($id);
        $item = $cart_item->item;
        $max_price = $item->category->max_price;
        $validated = $request->validate([
            'price' => ['required', 'float', 'max:'.$max_price],
        ]);

        if(Auth::check() && $item->user->is(Auth::user())){
            $cart = $cart_item->cart;
            $due_date = $validated['due_date'] ?? $cart->due_date;
            dd($due_date);
            // DB::transaction(function () use ($cart_item, $item, $validated) {
            //     $customer = $cart->user_id;


            //     $priority_days = 4;
            //     $complexity = $item->category->max_time * $cart_item->quantity;

            //     $due_date->add(new DateInterval("PT{$complexity}H"))
            //         ->add(new DateInterval("P{$priority_days}D"));

                
            //     $task = Task::create([
            //             'cart_item_id' => $cart_item->id,
            //             'total_time' => $complexity,
            //             'done' => 0,
            //             'user_id' => Auth::id(),
            //         ]);
            //     $task->markPending();


            //     Order::create([
            //         'customer_id' => $customer,
            //         'cart_id' => $cart->id,
            //         'location' => 'Nairobi',
            //         'payment' => 'mpesa',
            //         'condition' => 'Good',
            //         'subtotal' => $validated['price'],
            //         'service' => 75,
            //         'due_date' => $due_date,
            //         'priority_days' => $priority_days,
            //         'delivery' => 'John',
            //         'grandtotal' => $validated['price'] + 75 + 100
            //     ]);
            // });
        }

        }
        public function show(){
            if(Auth::check()){
                $carts = Cart::where('status', '=', 'processing')
                ->where('user_id', '=', Auth::id())
                ->join('orders', 'carts.order_id', '=', 'orders.id', 'left')
                ->withSum('cartItem', 'quantity')
                ->get();
                
            
                return view('owner.pending', compact('carts'));
            }
            return redirect()->route('login');
        }
}
