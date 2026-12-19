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
        $cart_item = Cart_Item::findOrFail($id);
        $item = $cart_item->item;
        $max_price = $item->category->max_price;
        $validated = $request->validate([
            'price' => ['required', 'numeric', 'max:'.$max_price],
            'due_date' =>'nullable|date',
        ]);
        
        if(Auth::check() && $item->user->is(Auth::user())){
            DB::transaction(function () use ($cart_item, $item, $validated) {
                $cart = $cart_item->cart;
                $due_date = new DateTime($validated['due_date']) ?? new DateTime($cart->due_date);
                $customer = $cart->customer_id;
                
                $priority_days = 4;
                $complexity = $item->category->max_time * $cart_item->quantity;

                $due_date->add(new DateInterval("PT{$complexity}H"))
                    ->add(new DateInterval("P{$priority_days}D"));

                $item->update([
                    'price' => $validated['price']
                ]);
                $task = Task::create([
                        'cart_item_id' => $cart_item->id,
                        'total_time' => $complexity,
                        'done' => 0,
                        'user_id' => Auth::id(),
                    ]);
                $task->markPending();

                if($cart->order_id){
                    $cart->order->update([
                        'subtotal' => $validated['price'] * $cart_item->quantity,
                        'due_date' => $due_date,
                        'grandtotal' => $validated['price'] + 75 + 100
                    ]);
                    $order = $cart->order;
                }
                else{
                    $order =Order::create([
                        'customer_id' => $customer,
                        'cart_id' => $cart->id,
                        'location' => 'Nairobi',
                        'payment' => 'mpesa',
                        'condition' => 'Good',
                        'subtotal' => $validated['price'] * $cart_item->quantity,
                        'service' => 75,
                        'due_date' => $due_date,
                        'priority_days' => $priority_days,
                        'delivery' => 'John',
                        'grandtotal' => $validated['price'] + 75 + 100
                    ]);
                }
                
                $cart->update([
                    'order_id' => $order->id,
                ]);
            });
            return redirect()->route('show.requests')->with('success', "The price for your item has been set");
        }
        return back()->with('error', 'transaction failed');
    }
    public function show(){
        if(Auth::check()){
            $carts = Cart::where('status', '=', 'processing')
            ->select('carts.*', 'orders.subtotal')
            ->where('user_id', '=', Auth::id())
            ->join('orders', 'carts.order_id', '=', 'orders.id', 'left')
            ->withSum('cartItem', 'quantity')
            ->get();

            
        
            return view('owner.pending', compact('carts'));
        }
        return redirect()->route('login');
    }
}
