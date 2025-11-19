<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\OrderStoreRequest;
use App\Models\Order;
use App\Services\CartService;
use App\Services\OrderService;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Controller;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

final class OrderController extends Controller
{
    public function __construct(
        private readonly CartService $cartService,
        private readonly OrderService $orderService,
    ) {}

    public function store(OrderStoreRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $cart = $this->cartService->getCurrentCart();

        /** @var string $email */
        $email = $data['email'];
        try {
            $order = $this->orderService->createOrderFromCart($cart, $email);
        } catch (Exception $e) {
            throw ValidationException::withMessages([
                'cart' => $e->getMessage(),
            ]);
        }

        return redirect()->route('orders.confirmation', $order->uuid);
    }

    public function confirmation(Order $order): Response
    {
        $order->load('tickets.seat', 'tickets.schedule.movie', 'tickets.schedule.hall');

        return Inertia::render('Orders/Confirmation', [
            'order' => $order,
        ]);
    }
}
