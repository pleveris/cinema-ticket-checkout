<?php

declare(strict_types=1);

namespace App\Services;

use App\Jobs\GenerateTicketPdfJob;
use App\Jobs\SendOrderEmailJob;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\Ticket;
use Exception;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

final class OrderService
{
    /**
     * @throws Exception
     */
    public function createOrderFromCart(Cart $cart, string $email): Order
    {
        $cart->loadMissing('items.schedule', 'items.seat');

        if ($cart->items->isEmpty()) {
            throw new Exception('Cart is empty.');
        }

        /** @var CartItem $firstItem */
        $firstItem = $cart->items->first();

        $scheduleId = $firstItem->schedule_id;

        $lock = Cache::lock("schedule:{$scheduleId}:booking", 10);

        /** @var Order $order */
        $order = $lock->block(5, function () use ($cart, $email, $scheduleId): Order {
            return DB::transaction(function () use ($cart, $email, $scheduleId): Order {
                /** @var Collection<int, CartItem> $items */
                $items = $cart->items;

                $seatIds = $items->pluck('seat_id')->all();

                $conflicts = Ticket::query()
                    ->where('schedule_id', $scheduleId)
                    ->whereIn('seat_id', $seatIds)
                    ->exists();

                if ($conflicts) {
                    throw new Exception('One or more selected seats are no longer available.');
                }

                $order = Order::create([
                    'cart_id' => $cart->id,
                    'email' => $email,
                    'total_price' => $items->sum('price'),
                    'uuid' => (string) Str::uuid(),
                ]);

                foreach ($items as $item) {
                    /** @var CartItem $item */
                    Ticket::create([
                        'order_id' => $order->id,
                        'schedule_id' => $item->schedule_id,
                        'seat_id' => $item->seat_id,
                        'uuid' => (string) Str::uuid(),
                        'ticket_used' => false,
                        'pdf_path' => null,
                    ]);
                }

                $cart->items()->delete();

                GenerateTicketPdfJob::dispatch($order->id);
                SendOrderEmailJob::dispatch($order->id);

                return $order;
            });
        });

        return $order;
    }
}
