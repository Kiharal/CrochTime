<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Task extends Model
{
    /** @use HasFactory<\Database\Factories\TaskFactory> */
    use HasFactory;

    protected $fillable = [
        'Status',
        'total_time',
        'done',
        'user_id',
        'cart_item_id'
    ];


    public function cartItem(){
        return $this->belongsTo(Cart_Item::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function table(): HasMany
    {
        return $this->hasMany(Timetable_task::class);
    }

    public function markTransit(): void
    {
        $this->update([
            'Status' => 'transit',
        ]);
    }

    public function markPending(): void
    {
        $this->update([
            'Status' => 'pending',
        ]);
    }

    public function markCompleted(): void
    {
        $this->update(['Status' => 'completed']);
    }

    public function markCancelled(): void
    {
        $this->update(['Status' => 'cancelled']);
    }

    public function markProcessing(): void
    {
        $this->update(['Status' => 'processing']);
    }

}
