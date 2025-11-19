<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Cart;

final class CartService
{
    public function getCurrentCart(): Cart
    {
        $sessionId = session()->getId();

        /** @var Cart $cart */
        $cart = Cart::firstOrCreate([
            'session_id' => $sessionId,
        ]);

        return $cart;
    }
}
