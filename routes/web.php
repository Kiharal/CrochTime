<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\TableWebhookController;
use App\Http\Controllers\TaskController;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ItemController;


//Customer level CRUD routes
Route::get('/feed', [ItemController::class, 'index'])->name('launch');
Route::get('/feed/{item}/post', [ItemController::class, 'show'])->name('item.show');
Route::get('feed/@{id}/posts', [ItemController::class, 'showIndex'])->name('owner.show');
Route::middleware('auth:customer')->group(function () {
    Route::post('item/{item}/like', [CartController::class, 'likeItem'])->name('like.item');
    Route::delete('item/{item}/like', [CartController::class, 'unlikeItem'])->name('like.item');
}) ;

//Custom Order
Route::get('feed/category/{id}/prices', [ItemController::class, 'getPrices'])->name('category.prices');
Route::get('feed/@{user}/custom', [ItemController::class, 'createCustom'])
    ->middleware('auth:customer')
    ->name('custom.create.order');
Route::post('feed/@{user}/custom', [ItemController::class, 'storeCustom'])->name('custom.create.store');

//Cart
Route::get('/customer/cart', [CartController::class, 'show'])->name('cart.show');
Route::get('/check/cart', [CartController::class, 'check_session'])->name('cart.check');
Route::post('/customer/cart/add', [CartController::class, 'addItem'])->name('cart.add');
Route::post('/customer/cart/remove', [CartController::class, 'removeItem'])->name('cart.remove');
Route::post('cart/store/order', [CartController::class, 'store'])->name('cart.store');
Route::post('/customer/cart/item/del', [CartController::class, 'deleteItem'])->name('cart.delete');

//Owner level routes for posts
Route::get('/feed/post/create', [ItemController::class, 'create'])->name('item.create');
Route::post('feed/post', [ItemController::class, 'store'])->name('item.store');
Route::get('/completed/{task}-{customer}-{order}/task', [TaskController::class, 'completed_task'])->name('completed.task');
Route::get('/partial/{timetable_task}/completed', [TaskController::class, 'partial_completion'])->name('partial.completion');
Route::get('/orders/requests', [OrderController::class, 'show'])->name('show.requests');
Route::get('/orders/{cart}/data', [CartController::class, 'userShow'])->name('owner.cart');
Route::get('/orders/{cart}-{customer}-{order}/to/customer', [TaskController::class, 'markCustomer'])->name('owner.to.customer');
Route::post('/orders/{id}/requests', [OrderController::class, 'acceptCustom'])->name('owner.orders.store');




//Owner level for task management
Route::get('/',[TaskController::class, 'index'])->name('task.index');
Route::get('/completed',[TaskController::class, 'indexCompleted'])->name('task.index.completed');
Route::get('/onTransit/{task}',[TaskController::class, 'onTransit'])->name('packed.task');


//test
Route::get('/test', [TaskController::class, 'test']);
Route::get('/api/setTable', [TaskController::class, 'setTable'])->name('setTable');
Route::get('/timetable/{id}', [TaskController::class, 'viewTable'])->name('viewTable');


//API shiiii
Route::post('/callback', TableWebhookController::class)->name('timetable.callback');
Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Auth::routes();
// routes/web.php
Route::prefix('customer')->name('customer.')->group(base_path('routes/customer-auth.php'));

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('/debug-scheme', fn () => [
    'is_secure'   => request()->isSecure(),
    'scheme'      => request()->getScheme(),
    'x_fwd_proto' => request()->header('x-forwarded-proto'),
    'asset_url'   => asset('build/test.css'),
]);