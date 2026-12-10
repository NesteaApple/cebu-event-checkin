<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Your QR Ticket — {{ $registration->event->title }}</title>
</head>
<body style="margin:0;padding:24px;background:#f8fafc;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,sans-serif;color:#0f172a;">
    <div style="max-width:520px;margin:0 auto;background:#ffffff;border:1px solid #e2e8f0;border-radius:16px;overflow:hidden;">
        <div style="background:#4f46e5;color:#ffffff;padding:24px;">
            <div style="font-size:12px;text-transform:uppercase;letter-spacing:1.2px;opacity:0.85;">Confirmed Event Ticket</div>
            <h1 style="margin:8px 0 4px;font-size:22px;line-height:1.3;">{{ $registration->event->title }}</h1>
            <div style="font-size:14px;opacity:0.95;">
                {{ $registration->event->formattedDate() }} · {{ $registration->event->formattedTimeRange() }}
            </div>
        </div>

        <div style="padding:24px;">
            <p style="margin:0 0 16px;font-size:15px;">
                Hi <strong>{{ $registration->full_name }}</strong>, your seat is confirmed! Present your QR code or ticket code at the door for fast check-in.
            </p>

            <div style="background:#f1f5f9;border-radius:12px;padding:16px;text-align:center;margin-bottom:20px;">
                <div style="font-size:11px;text-transform:uppercase;letter-spacing:1px;color:#64748b;font-weight:700;">Ticket Code</div>
                <div style="margin-top:6px;font-family:monospace;font-size:20px;font-weight:800;letter-spacing:1.5px;color:#0f172a;">
                    {{ $registration->ticket_code }}
                </div>
            </div>

            <table style="width:100%;border-collapse:collapse;font-size:14px;margin-bottom:20px;">
                <tr>
                    <td style="padding:6px 0;color:#64748b;">Venue</td>
                    <td style="padding:6px 0;text-align:right;font-weight:600;">{{ $registration->event->venue }}</td>
                </tr>
                <tr>
                    <td style="padding:6px 0;color:#64748b;">Date &amp; Time</td>
                    <td style="padding:6px 0;text-align:right;font-weight:600;">{{ $registration->event->formattedDate() }}, {{ $registration->event->formattedTimeRange() }}</td>
                </tr>
                <tr>
                    <td style="padding:6px 0;color:#64748b;">Attendee</td>
                    <td style="padding:6px 0;text-align:right;font-weight:600;">{{ $registration->full_name }}</td>
                </tr>
            </table>

            <div style="text-align:center;margin:24px 0;">
                <a href="{{ $ticketUrl }}"
                   style="display:inline-block;background:#4f46e5;color:#ffffff;text-decoration:none;font-weight:700;font-size:14px;padding:12px 24px;border-radius:10px;">
                    Open My Mobile QR Ticket
                </a>
            </div>

            <div style="text-align:center;margin-top:16px;">
                {!! $qrSvg !!}
            </div>

            <p style="margin:20px 0 0;font-size:12px;color:#64748b;text-align:center;">
                Need to cancel or look up your ticket later? Use your ticket code and email on the Find My Ticket page.
            </p>
        </div>
    </div>
</body>
</html>
