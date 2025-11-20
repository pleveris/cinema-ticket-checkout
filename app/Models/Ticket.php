<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $schedule_id
 * @property string $order_id
 * @property-read Seat $seat
 * @property-read Schedule $schedule
 * @property-read Order $order
 */
final class Ticket extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'order_id',
        'schedule_id',
        'seat_id',
        'uuid',
        'ticket_used',
        'pdf_path',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'ticket_used' => 'bool',
    ];

    /**
     * @return BelongsTo<Order, $this>
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * @return BelongsTo<Schedule, $this>
     */
    public function schedule(): BelongsTo
    {
        return $this->belongsTo(Schedule::class);
    }

    /**
     * @return BelongsTo<Seat, $this>
     */
    public function seat(): BelongsTo
    {
        return $this->belongsTo(Seat::class);
    }
}
