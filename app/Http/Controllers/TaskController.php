<?php

namespace App\Http\Controllers;

use App\Jobs\createTimetableJob;
use App\Models\Cart;
use App\Models\Cart_Item;
use App\Models\Task;
use App\Models\Timetable;
use App\Models\Timetable_task;
use DB;
use Illuminate\Support\Facades\Auth;
class TaskController extends Controller
{
    public function index(){
        $tasks = Task::select('tasks.cart_item_id','tasks.total_time',  'tasks.id',
        'tasks.Status', DB::raw('total_time - done as work_remaining'),
        'items.item_name', 'items.image_path', 'items.description', 'items.price',
         'cart_item.quantity','orders.due_date', 'carts.order_id')
            ->join('cart_item', 'tasks.cart_item_id', '=', 'cart_item.id')
            ->join('carts', 'cart_item.cart_id', '=', 'carts.id')
            ->join('items', 'cart_item.item_id', '=', 'items.id')
            ->join('orders', 'carts.order_id', '=', 'orders.id')
            ->paginate(14);
        
        
        
        
        return view('owner.view', compact('tasks'));
    }

    public function setTable(){
        if(!Auth::check()){
            return redirect()->route('login');
        }
        $timetable = Timetable::create([
                'max_time' => 8,
                'user_id' => Auth::id(),
        ]);
        $timetable->markProcessing();
        createTimetableJob::dispatch($timetable);

        return view('owner.processing', compact('timetable'));
    }

    public function test(){
        
        $request = Task::select('tasks.id',
                                DB::raw('(tasks.total_time - tasks.done) as process_time'),
                                DB::raw('1/DATEDIFF(orders.due_date, CURDATE())'))
                        ->whereIn('tasks.Status', ['pending', 'processing'])
                        ->join('cart_item', 'tasks.cart_item_id', 'cart_item.id', 'inner')
                        ->join('carts', 'cart_item.cart_id', '=', 'carts.id', 'inner')
                        ->join('orders', 'carts.order_id', '=', 'orders.id', 'inner')
                        ->get();
        dd($request->map->only(['id', 'process_time', 'complexity']));
    }

    public function viewTable($id){
        //validate user
        
        $current = Timetable_task::where('timetable_id', '=', $id)
        ->where('is_extra', false)
        ->paginate(10, '*', 'currentPage');
        
        $extra = Timetable_task::where('timetable_id', '=', $id)
        ->where('is_extra', true)
        ->paginate(10, '*', 'extraPage');

        //check if value exists
        if($current->total() + $extra->total() == 0){
            //Handle lack of tasks
            Timetable::findOrFail($id)->markFailed();
            return redirect()->route('task.index')->withErrors(['message' => 'no tasks for today']);
        }
        
        
        //render values
        return view('welcome', compact('current', 'extra'));

    }

    public function completed_task($task){
        if(!Auth::check()){
            return redirect()->route('login');
        }
        $task = Task::findOrFail($task);
        if($task->user->is(Auth::user())){
            DB::transaction(function () use ($task) {
                
                $task->update([
                    'done' => $task->total_time
                ]);
                $task->markCompleted();
            });
            return redirect()->route('task.index');
        }
        abort(419);

    }

    public function partial_completion(Timetable_task $timetable_task){
        
        if(Auth::check() && $timetable_task->timetable->user->is(Auth::user())){
            $task = $timetable_task->taskDetail;
            $task->update([
                'done' => $timetable_task->taskDetail->done + $timetable_task->time_assigned
            ]);
            return redirect()->route('task.index');
        }
        return redirect()->route('launch');

    }

    public function markCustomer(Cart $cart){
        
        $cart->markPending();
        return redirect()->route('task.index');
    }
}
