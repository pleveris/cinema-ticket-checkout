<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

final class Cart extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'session_id',
        'email',
    ];

    /**
     * @return HasMany<CartItem, $this>
     */
    public function items(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }

    /**
     * @return HasOne<Order, $this>
     */
    public function order(): HasOne
    {
        return $this->hasOne(Order::class);
    }

    public function getTotalAttribute(): string
    {
        /** @var float|int|string $sum */
        $sum = $this->items->sum('price');

        return (string) $sum;
    }
}
