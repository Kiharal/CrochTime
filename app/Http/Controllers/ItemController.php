<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreItemRequest;
use App\Mail\OrderRequest;
use App\Models\Cart;
use App\Models\Cart_Item;
use App\Models\category;
use App\Models\color_item;
use App\Models\Item;
use App\Models\Order;
use App\Models\Task;
use App\Models\User;
use DateInterval;
use DateTime;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;


class ItemController extends Controller
{
    //Customer side
    public function index(){
        
        $items = Item::join('users', 'users.id', '=', 'items.user_id')
                ->select('items.*', 'users.name', 'users.avatar', 'users.role', 'users.username')
                ->where('is_active', '=', true)
                ->withCount('likers')
                ->withExists(['likers as liked' => fn ($q) =>
                 $q->WhereKey(Auth::guard('customer')->id())
                 ])
                ->latest()
                ->get();

        return view('customer.view', compact('items'));
    }

    //Owner Side
    public function create(){
        $colours = color_item::all()->where('is_active', '=', true);
        $categories = category::all()->where('is_active','=', true);
        return view('owner.create', compact('colours', 'categories'));
    }

    public function showIndex($id){
        $user = User::where('username', '=', $id)->first();
        $items = Item::join('users', 'users.id', '=', 'items.user_id')
                ->select('items.*', 'users.name',
                'users.role', 'users.avatar', 'users.username')
                ->where('user_id', '=', $user->id)
                ->latest()
                ->paginate(14);
        
        return view('owner.show', compact('items', 'user'));
    
    }

    public function getPrices(int $id){
        if(Auth::guard('customer')->guest()){
            redirect()->route('customer.login');
        }
        
        if(category::where('id',$id)->exists() && Auth::guard('customer')->check()){
            $category = category::findOrFail($id);
            return [
                'category' => $category->category,
                'min' =>$category->min_price,
                'max' =>$category->max_price
                ];
        }

        abort(403);
    }
    
    public function createCustom(User $user){
        if(Auth::guard('customer')->guest()){
            redirect()->route('customer.login');
        }
        $colours = color_item::all()->where('is_active', '=', true);
        $categories = category::all()->where('is_active','=', true);
        return view('customer.custom', compact('colours', 'categories', 'user'));
    }

    public function storeCustom(StoreItemRequest $request, User $user){
        if(Auth::guard('customer')->guest()){
            abort(403);
        }
        $customer = Auth::guard('customer')->user();

        $validated = $request->validate([
            'item_name'=>'required',
            'colours' => 'required|array|min:1|max:10|',
            'colours.*' => 'integer',
            'category' => 'required|integer',
            'image'=>'required|image',
            'description'=>'required|min:3|max:300',
            'qty' => 'required|integer|between:1,100',
        ]);

        DB::transaction(function () use ($validated, $user, $customer) {
            //Draw category time
            $due_date = new DateTime();
            $priority_days = 4;
            $category = Category::select('max_time', 'max_price')
            ->findOrFail($validated['category']);

            $complexity = $category->max_time * $validated['qty'];

            $due_date->add(new DateInterval("PT{$complexity}H"))
                ->add(new DateInterval("P{$priority_days}D"));

            
            
            $item = Item::create([
               'description' => $validated['description'],
                'item_name' => $validated['item_name'],
                'image_path' => Storage::disk('public')->put('posts/', $validated['image']),
                'category_id' => $validated['category'],
                'price' => 0,
                'user_id' => $user->id,
                'like_count' => 0,
                'is_active' => false
            ]);
            $cart =Cart::create([
                'status' => 'processing',
                'due_date' =>$due_date,
                'customer_id' => $customer->id,
                'user_id' => $user->id,
            ]);
            Cart_Item::create([
                'cart_id' => $cart->id,
                'item_id' => $item->id,
                'quantity' => $validated['qty'],
                
            ]);
            Mail::to($customer->email)->queue(
                new OrderRequest($item)
            );
            return redirect()->route('launch')->with('success', 'Congratulations! Your request has been made and received. We are currently processing your order');
        });
    
        return redirect()->route('launch')->with('error', 'Your transaction failed. Please try again');

    }

    //Owner side
    public function store(StoreItemRequest $request){
        //Validations done in custom Sytroe Item request obvi
        
        if(Auth::user()){
            $user = Auth::id();
        }
        else{
            return redirect()->route('login');
        }

        $validated = $request->validate([
            'item_name'=>'required',
            'colours' => 'required|array|min:1|max:10|',
            'colours.*' => 'integer',
            'category' => 'required|integer',
            'image'=>'required|image',
            'description'=>'required|min:3|max:300'
        ]);

        
        $file = $request->file('image');
        DB::transaction(function () use ($validated, $file, $user) {
            $filename = Storage::disk('public')->put('/posts', $file);
        
            Item::create([
                'description' => $validated['description'],
                'item_name' => $validated['item_name'],
                'image_path' => $filename,
                'category_id' => $validated['category'],
                'user_id' => $user,
                'like_count' => 0,
                'is_active' => true
            ]);

        });
        return redirect()->route('launch')->with('message', 'Posted!');
    }

    //Customer side
    public function show(Item $item){
        return view('customer.show', compact('item'));
    }

    //Owner side
    public function edit(Item $item){
        #$u_id == auth()->user();
        return view('owner.edit', compact('item'));
    }


    //Owner side
    public function update(Request $request, Item $item){
        $user = $item->user;

        $file = $request->file('image');
        $path = $file->store('image', 'public');

        $validated = $request->validate([
            'description' => ['max:600']
        ]);

        Item::update($validated);

        return redirect()->route('customer.view')->with('message', 'Updated Post!');
    }

    //Owner side
    public function destroy(Item $item){
        //Autheticate user

        Item::destroy($item);
        return redirect()->route('customer.view')->with('message', 'Deleted Post!');
    }
}
