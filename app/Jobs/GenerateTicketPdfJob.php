<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;
use TCPDF;

final class GenerateTicketPdfJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $orderId;

    /**
     * Create a new job instance.
     */
    public function __construct(int $orderId)
    {
        $this->orderId = $orderId;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        /** @var Order $order */
        $order = Order::with('tickets.seat', 'tickets.schedule.movie', 'tickets.schedule.hall')
            ->findOrFail($this->orderId);

        /**
         * @var TCPDF $pdf
         */
        $pdf = new TCPDF();
        $pdf // @phpstan-ignore-line
            ->SetCreator('Cinema Ticket System')
            ->SetAuthor('Cinema Ticket System')
            ->SetTitle('Cinema Tickets - '.$order->uuid)
            ->SetMargins(15, 20, 15);

        foreach ($order->tickets as $ticket) {
            $pdf->AddPage();

            $schedule = $ticket->schedule;
            $movie = $schedule->movie;
            $hall = $schedule->hall;
            $seat = $ticket->seat;

            $pdf // @phpstan-ignore-line
                ->SetFont('helvetica', 'B', 16)
                ->Cell(0, 10, $movie?->title, 0, 1)
                ->SetFont('helvetica', '', 12)
                ->Ln(2)
                ->Cell(0, 8, 'Date & Time: '.$schedule->starts_at->format('Y-m-d H:i'), 0, 1)
                ->Cell(0, 8, 'Hall: '.$hall?->name, 0, 1)
                ->Cell(0, 8, 'Seat: '.$seat->label, 0, 1)
                ->Ln(10)
                ->SetFont('helvetica', '', 10)
                ->MultiCell(0, 6, "Please arrive at least 10 minutes before the showtime.\nPresent this ticket at the entrance.", 0, 'L')
                ->Ln(10);

            $ticketUrl = url('/api/v1/ticket/'.$ticket->uuid);

            $pdf->write2DBarcode(
                $ticketUrl,
                'QRCODE,H',
                15,
                80,
                40,
                40
            );

            $pdf // @phpstan-ignore-line
                ->SetXY(60, 80)
                ->SetFont('helvetica', '', 9)
                ->MultiCell(0, 5, "Scan this QR code at the entrance.\nURL: ".$ticketUrl, 0, 'L');
        }

        $relativePath = 'tickets/order-'.$order->uuid.'.pdf';

        $pdfContent = $pdf->Output('', 'S');

        Storage::disk('local')->put($relativePath, $pdfContent);

        $order->tickets()->update([
            'pdf_path' => $relativePath,
        ]);
    }
}
