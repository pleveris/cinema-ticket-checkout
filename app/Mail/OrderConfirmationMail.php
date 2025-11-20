<?php

declare(strict_types=1);

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;

final class OrderConfirmationMail extends Mailable implements ShouldQueue
{
    use Queueable;
    use SerializesModels;

    public Order $order;

    /**
     * Create a new message instance.
     */
    public function __construct(Order $order)
    {
        $this->order = $order->loadMissing('tickets.schedule');
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Your Cinema Tickets',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'mail.order.confirmation',
            with: [
                'order' => $this->order,
            ],
        );
    }

    public function build(): static
    {
        /** @var string|null $pdfPath */
        $pdfPath = $this->order->tickets->first()->pdf_path ?? null;

        if ($pdfPath !== null && Storage::disk('local')->exists($pdfPath)) {
            $this->attachFromStorageDisk('local', $pdfPath, 'tickets.pdf');
        }

        return $this;
    }
}
