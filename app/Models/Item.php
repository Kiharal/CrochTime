<?php

namespace App\Models;

use App\Models\Review;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Item extends Model
{
    /** @use HasFactory<\Database\Factories\ItemFactory> */
    use HasFactory;

    protected $fillable = [
        'description',
        'item_name',
        'price',
        'category_id',
        'image_path',
        'waist',
        'length',
        'chest',
        'user_id',
        'like_count',
        'is_active'
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean'
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function cart(): BelongsToMany
    {
        return $this->belongsToMany(Cart::class);
    }

    public function review(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function likers(): BelongsToMany
    {
        return $this->belongsToMany(Customer::class, 'likes')->withTimestamps();
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(category::class);
    }
}
