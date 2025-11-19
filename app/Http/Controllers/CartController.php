<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\CartUpdateRequest;
use App\Models\Schedule;
use App\Models\Ticket;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Controller;
use Inertia\Inertia;
use Inertia\Response;

final class CartController extends Controller
{
    public function __construct(
        private readonly CartService $cartService,
    ) {}

    public function show(): Response
    {
        $cart = $this->cartService->getCurrentCart()
            ->load('items.schedule.movie', 'items.seat');

        return Inertia::render('Cart/Show', [
            'cart' => $cart,
            'items' => $cart->items,
        ]);
    }

    public function update(CartUpdateRequest $request): RedirectResponse
    {
        $data = $request->validated();

        /** @var Schedule $schedule */
        $schedule = Schedule::findOrFail($data['schedule_id']);

        /** @var array<int> $seatIds */
        $seatIds = $data['seats'];

        $cart = $this->cartService->getCurrentCart();

        /** @var array<int> $hallSeatIds */
        $hallSeatIds = $schedule->hall?->seats()->pluck('id')->all();

        foreach ($seatIds as $seatId) {
            if (! in_array($seatId, $hallSeatIds, true)) {
                return back()->withErrors([
                    'seats' => 'Invalid seat selection.',
                ]);
            }
        }

        $taken = Ticket::query()
            ->where('schedule_id', $schedule->id)
            ->whereIn('seat_id', $seatIds)
            ->exists();

        if ($taken) {
            return back()->withErrors([
                'seats' => 'Some selected seats are already booked. Please choose different seats.',
            ]);
        }

        $cart->items()->where('schedule_id', $schedule->id)->delete();

        foreach ($seatIds as $seatId) {
            $cart->items()->create([
                'schedule_id' => $schedule->id,
                'seat_id' => $seatId,
                'price' => $schedule->base_price,
            ]);
        }

        return redirect()->route('cart.show');
    }
}
