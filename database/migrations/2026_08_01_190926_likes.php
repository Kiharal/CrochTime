<?php

use App\Models\Customer;
use App\Models\Item;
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
        Schema::create('likes', function (Blueprint $table)
        {
            $table->foreignIdFor(Item::class)->constrained()->cascadeOnDelete();
            $table->foreignIdFor(Customer::class)->constrained();
            $table->timestamps();

            $table->primary(['item_id', 'customer_id']);
        });
        Schema::create('reviews', function (Blueprint $table)
        {
            $table->integer('rating');
            $table->longText('comment');
            $table->foreignIdFor(Item::class)->constrained()->cascadeOnDelete();
            $table->foreignIdFor(Customer::class)->constrained();

            $table->primary(['item_id', 'customer_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropDatabaseIfExists('reviews');
        Schema::dropDatabaseIfExists('likes');
    }
};
