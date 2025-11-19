<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Schedule;
use App\Models\Ticket;
use App\Services\CartService;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Cache;
use Inertia\Inertia;
use Inertia\Response;

final class ScheduleController extends Controller
{
    public function __construct(
        private readonly CartService $cartService,
    ) {}

    public function index(): Response
    {
        $schedules = Cache::remember('schedules:list', 60, static function () {
            return Schedule::query()
                ->with(['movie', 'hall'])
                ->orderBy('starts_at')
                ->get();
        });

        return Inertia::render('Schedules/Index', [
            'schedules' => $schedules,
        ]);
    }

    public function show(Schedule $schedule): Response
    {
        $schedule->load(['movie', 'hall']);

        $seats = Cache::remember(
            "hall:{$schedule->hall_id}:seats",
            600,
            static fn () => $schedule->hall
                ?->seats()
                ->orderBy('row')
                ->orderBy('number')
                ->get()
        );

        $occupiedSeatIds = Ticket::query()
            ->where('schedule_id', $schedule->id)
            ->pluck('seat_id');

        $cart = $this->cartService->getCurrentCart()->load('items');
        $cartSeatIds = $cart->items
            ->where('schedule_id', $schedule->id)
            ->pluck('seat_id')
            ->values();

        return Inertia::render('Schedules/Show', [
            'schedule' => $schedule,
            'seats' => $seats,
            'occupiedSeatIds' => $occupiedSeatIds,
            'cartSeatIds' => $cartSeatIds,
        ]);
    }
}
