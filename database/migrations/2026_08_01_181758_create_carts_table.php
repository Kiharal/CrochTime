<?php

use App\Models\Cart;
use App\Models\Customer;
use App\Models\Item;
use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('carts', function (Blueprint $table) {
            $table->id();
            $table->enum('status', ['pending', 'processing', 'transit', 'completed', 'customer_acceptance']);
            $table->date('due_date')->nullable();
            $table->foreignIdFor(Order::class)->nullable();
            $table->foreignIdFor(User::class)->nullable();
            $table->foreignIdFor(Customer::class)->nullable();

            $table->timestamps();
        });
        Schema::create('cart_item', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Cart::class);
            $table->foreignIdFor(Item::class);
            $table->integer('quantity');
            $table->integer('waist')->nullable();
            $table->integer('length')->nullable();
            $table->integer('chest')->nullable();
            $table->enum("units", ["cm", "nch"])->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('carts');
        Schema::dropIfExists('cart_item');
    }
};
