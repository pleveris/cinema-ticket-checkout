<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Your Cinema Tickets</title>
</head>
<body style="margin:0; padding:0; font-family: Arial, sans-serif; background-color:#f3f4f6;">
<table width="100%" cellpadding="0" cellspacing="0" role="presentation" style="background-color:#f3f4f6; padding: 24px 0;">
    <tr>
        <td align="center">
            <table width="600" cellpadding="0" cellspacing="0" role="presentation" style="background-color:#ffffff; border-radius:8px; overflow:hidden; box-shadow:0 1px 3px rgba(15,23,42,0.12);">
                <tr>
                    <td style="padding:20px 24px; background-color:#111827;">
                        <h1 style="margin:0; font-size:20px; color:#f9fafb;">
                            Your cinema tickets are ready!
                        </h1>
                    </td>
                </tr>

                <tr>
                    <td style="padding:24px;">
                        <p style="margin:0 0 12px; font-size:14px; color:#111827;">
                            Hello,
                        </p>

                        <p style="margin:0 0 16px; font-size:14px; color:#111827; line-height:1.5;">
                            Thank you for your order! Your tickets are attached as a PDF to this email.
                        </p>

                        <table cellpadding="0" cellspacing="0" role="presentation" style="width:100%; margin-bottom:16px; font-size:14px; color:#111827;">
                            <tr>
                                <td style="padding:4px 0; width:120px; color:#6b7280;">
                                    Order ID:
                                </td>
                                <td style="padding:4px 0; font-family: monospace;">
                                    {{ $order->uuid }}
                                </td>
                            </tr>
                            <tr>
                                <td style="padding:4px 0; color:#6b7280;">
                                    Email:
                                </td>
                                <td style="padding:4px 0;">
                                    {{ $order->email }}
                                </td>
                            </tr>
                            <tr>
                                <td style="padding:4px 0; color:#6b7280;">
                                    Total:
                                </td>
                                <td style="padding:4px 0; font-weight:bold;">
                                    {{ number_format((float) $order->total_price, 2) }} €
                                </td>
                            </tr>
                        </table>

                        <p style="margin:0 0 12px; font-size:14px; color:#111827; font-weight:bold;">
                            Tickets:
                        </p>

                        @if($order->tickets->isNotEmpty())
                            <table cellpadding="0" cellspacing="0" role="presentation" style="width:100%; border-collapse:collapse; font-size:13px; margin-bottom:16px;">
                                <thead>
                                <tr>
                                    <th align="left" style="padding:8px; border-bottom:1px solid #e5e7eb; color:#6b7280; font-weight:600;">
                                        Movie
                                    </th>
                                    <th align="left" style="padding:8px; border-bottom:1px solid #e5e7eb; color:#6b7280; font-weight:600;">
                                        Date &amp; time
                                    </th>
                                    <th align="left" style="padding:8px; border-bottom:1px solid #e5e7eb; color:#6b7280; font-weight:600;">
                                        Hall
                                    </th>
                                    <th align="left" style="padding:8px; border-bottom:1px solid #e5e7eb; color:#6b7280; font-weight:600;">
                                        Seat
                                    </th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($order->tickets as $ticket)
                                    @php
                                        $schedule = $ticket->schedule;
                                        $movie = $schedule?->movie;
                                        $hall = $schedule?->hall;
                                    @endphp
                                    <tr>
                                        <td style="padding:8px; border-bottom:1px solid #f3f4f6;">
                                            {{ $movie?->title ?? 'Movie' }}
                                        </td>
                                        <td style="padding:8px; border-bottom:1px solid #f3f4f6;">
                                            @if($schedule?->starts_at)
                                                {{ $schedule->starts_at->format('Y-m-d H:i') }}
                                            @else
                                                &mdash;
                                            @endif
                                        </td>
                                        <td style="padding:8px; border-bottom:1px solid #f3f4f6;">
                                            {{ $hall?->name ?? 'Hall' }}
                                        </td>
                                        <td style="padding:8px; border-bottom:1px solid #f3f4f6;">
                                            {{ $ticket->seat?->label ?? 'Seat' }}
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        @else
                            <p style="margin:0 0 16px; font-size:13px; color:#6b7280;">
                                No ticket details available.
                            </p>
                        @endif

                        <p style="margin:0 0 8px; font-size:13px; color:#4b5563; line-height:1.5;">
                            Please arrive at least 10 minutes before the showtime and have your QR code ready at the entrance.
                        </p>

                        <p style="margin:0 0 0; font-size:13px; color:#9ca3af;">
                            Enjoy the movie! 🍿
                        </p>
                    </td>
                </tr>

                <tr>
                    <td style="padding:16px 24px; background-color:#f9fafb; text-align:center; font-size:11px; color:#9ca3af;">
                        This is an automated email. Please do not reply!
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
</body>
</html>
