<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cart extends Model
{
     /** @use HasFactory<\Database\Factories\cartFactory> */
    use HasFactory;
    protected $fillable = [
        'status',
        'order_id',
        'customer_id',
        'user_id',
        'due_date',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function cartItem(): HasMany
    {
        return $this->hasMany(Cart_Item::class);
    }
    
    public function markCustomer()
    {
        $this->update([
            'status' => 'customer_acceptance'
        ]);
    }
    public function markTransit(): void
    {
        $this->update([
            'status' => 'transit',
        ]);
    }

    public function markPending(): void
    {
        $this->update([
            'status' => 'pending',
        ]);
    }

    public function markCompleted(): void
    {
        $this->update(['status' => 'completed']);
    }

    public function markCancelled(): void
    {
        $this->update(['status' => 'cancelled']);
    }

    public function markProcessing(): void
    {
        $this->update(['status' => 'processing']);
    }

}
