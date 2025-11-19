<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use Illuminate\Http\JsonResponse;

final class TicketController extends Controller
{
    public function __invoke(string $uuid): JsonResponse
    {
        /** @var Ticket $ticket */
        $ticket = Ticket::where('uuid', $uuid)->firstOrFail();

        $alreadyUsed = $ticket->ticket_used;

        if (! $alreadyUsed) {
            $ticket->update([
                'ticket_used' => true,
            ]);
        }

        return response()->json([
            'ticket_used' => $alreadyUsed,
        ]);
    }
}
