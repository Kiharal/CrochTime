<?php

namespace App\Http\Controllers;

use App\Mail\NewFullOrder;
use App\Models\Cart;
use App\Models\Cart_Item;
use App\Models\Customer;
use App\Models\Item;
use App\Models\Order;
use App\Models\Task;
use DateInterval;
use DateTime;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Validator;

class CartController extends Controller
{
    public function show(){
        if(Auth::guard('customer')->guest()){
            return redirect()->route('customer.login');
        }

        $cart = session('cart');
        $subTotal = 0;
        $total = 0;

        //Total for all items
        foreach($cart as $item_id => $item){
            $total = ($item['qty'] ?? 0) * ( $item['price'] ?? 0);
         
            $cart[$item_id]['total'] = $total;
            $subTotal += $total;
        }
        session(['cart' => $cart]);
        
        return view('customer.checkout', ['cart' => $cart, 'total' =>$subTotal]);
    }

    public function check_session(){
        return [session()->exists('cart') && count(session('cart')) > 0];
    }

    
    public function userShow(Cart $cart){
        if(Auth::check()){
            $items = Cart::query()
                ->where('carts.id', $cart->id)
                ->join('cart_item', 'carts.id', '=', 'cart_item.cart_id')
                ->join('items', 'cart_item.item_id', '=', 'items.id')
                ->select('items.*', 'cart_item.quantity', 'cart_item.id')
                ->get();

            return view('owner.cartShow', compact('items'));
        }
        abort(401);
    }



    public function addItem(Request $request){
        $id = $request->input('item_id');
        $item = Item::findOrFail($id);
        $cart = session('cart', []);
        $cart[$item->id] = [
            'item_name' => $item->item_name,
            'price' => $item->price,
            'user_id' => $item->user_id,
            'qty' => ($cart[$item->id]['qty'] ?? 0) + 1,
            'complexity' =>  $item->category->max_time,
            'image_path' => $item->image_path,
        ];
        session(['cart' => $cart]);
        return json_encode([
            'qty' => $cart[$item->id]['qty'],
            'count' => empty($cart),
            
            ]);
    }

    public function removeItem(Request $request){
        $id = $request->input('item_id');
        $cart = session('cart', []);

        if( isset($cart[$id]) && $cart[$id]['qty'] > 1 ){
            $cart[$id]['qty'] -= 1;
            //Update session cart
            session(['cart' => $cart]);

            //return the quantity and whether items exist in the cart
            return json_encode([
                'qty' => $cart[$id]['qty'],
                'count' => empty($cart),
                ]);
            }
        elseif( isset($cart[$id]) && $cart[$id]['qty'] == 1 ){
            unset($cart[$id]);
            session(['cart' => $cart]);
            return json_encode([
                'qty' => 0,
                'count' => empty($cart),
                ]);
        }
        else {
            return json_encode([
                'qty' => 0,
                'count' => empty($cart),
                ]);
        }
    }

    public function likeItem(Item $item){
        if(Auth::guard('customer')->check()){
            $result = $item->likers()->syncWithoutDetaching(auth('customer')->id());
            if($result['attached']){
                $item->increment('like_count');
            }
            return json_encode([
                'count' => $item->like_count,
                'liked' => true
                ]);
        }
        return redirect()->route('customer.login');
    }

    public function unlikeItem(Item $item){
        if(Auth::guard('customer')->check()){

            $result = $item->likers()->detach(Auth::guard('customer')->id());
            if($result){
                $item->decrement('like_count');
                return json_encode(['count' => $item->like_count, 'liked' => false]);
            }
        }
        return redirect()->route('customer.login');
    }

    public function deleteItem(Request $request){
        #validate data
        $request->validate([
            'item_id' => ['required'],
            'total' => ['required']
        ]);
        #validate id and total

        $id = $request->input('item_id');
        $total = $request->input('total');
        $cart = session('cart');
        $message = $cart[$id]['item_name'] . ' has been deleted sucessfully';
        $total -= $cart[$id]['price'] * $cart[$id]['qty'];
        $total = "Total: Ksh. " . number_format($total);
        unset($cart[$id]);
        session(['cart' => $cart]);
        
        return json_encode(['message' => $message, 'total' => $total, 'change' => true]);

    }

    public function store(Request $request){
        if(Auth::guard('customer')->check()){
            $customer = Auth::guard('customer')->user();
        }
        else{
            #Redirect to customer authentication
            return redirect()->route('customer.login');
        }

        $cart_items = $request->session()->get('cart');
        $request->validate([
            'subTotal' => ['required'],
        ]);

        Validator::make(['cart' => $cart_items], [
            'cart' => 'required',
            'cart.*.item_name' => 'required',
            'cart.*.user_id' => 'required',
            'cart.*.price' => 'required|integer',
            'cart.*.qty' =>'required|integer',
            'cart.*.total' => 'required'
        ],
        )->validate();

        //Validate total
        //The tottal should be equal to the calculated total, otherwise the data entered is false
        //For future structure, revalidate the session
        //Confirm validity of subTotal
            /* if($total != $request->input('subTotal')){
                    return redirect()->route('cart.show')->with(['message' => 'Discrepancy in totals, please resend. t1: ' . $total . " t2:" . $request->input('subTotal')]);
            } */

           try {
               DB::transaction(function () use ($cart_items, $customer) {
                $cart = Cart::create([
                    'status' => 'pending'
                ]);

                $total = 0 ;
                $max_time = 0;
                $priority_days = 4;
                
                foreach($cart_items as $item_id => $item){
                    //Determine complexity of task

                    
                    $cart_item = Cart_Item::create([
                        'cart_id' => $cart->id,
                        'item_id' => $item_id,
                        'quantity' => $item['qty']
                    ]);
                    $task = Task::create([
                        'cart_item_id' => $cart_item->id,
                        'total_time' => $item['complexity'] * $item['qty'],
                        'user_id' => $item['user_id'],
                        'done' => 0,
                    ]);
                    $task->markPending();
                    
                    $max_time = max($task->total_time, $max_time);
                    
                    $total += $item['qty'] * $item['price'];
                    }
                    $due_date = new DateTime();
                    $due_date->add(new DateInterval("PT{$max_time}H"));
                $due_date->add(new DateInterval("P{$priority_days}D"));

                $order = Order::create([
                    'customer_id' => $customer->id,
                    'cart_id' => $cart->id,
                    'location' => 'Nairobi',
                    'payment' => 'mpesa',
                    'condition' => 'Good',
                    'subtotal' => $total,
                    'service' => 75,
                    'due_date' => $due_date,
                    'priority_days' => $priority_days,
                    'delivery' => 'John',
                    'grandtotal' => $total + 75 + 100
                    ]);
                    
                    
                Mail::to($customer->email)->queue(
                    new NewFullOrder($order)
                );
                $cart->update(['order_id' => $order->id]);
                
                session()->forget('cart');
                
                });
                }
                catch(Exception $e)
                {
                    return redirect()->back()->with(['error', ('Error: ' . $e)]);
            }
            return redirect()->route('launch')->with(['success' => 'Order placed successfully']);
        
    }
}
