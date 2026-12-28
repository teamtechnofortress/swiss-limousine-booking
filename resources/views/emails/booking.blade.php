<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="x-apple-disable-message-reformatting">
    <title>{{ $subject }}</title>
</head>
<body style="margin:0;background:#f3f5f8;color:#172033;font-family:Arial,Helvetica,sans-serif;-webkit-font-smoothing:antialiased;">
<div style="display:none;max-height:0;overflow:hidden;opacity:0;color:transparent;">{{ $preheader }}</div>
<table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background:#f3f5f8;">
    <tr>
        <td align="center" style="padding:28px 14px 40px;">
            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="max-width:640px;">
                <tr>
                    <td style="padding:0 8px 18px;">
                        <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
                            <tr>
                                <td style="vertical-align:middle;">
                                    @if($brandLogo)
                                        <img src="{{ $brandLogo }}" alt="{{ $brandName }}" style="display:block;max-width:190px;max-height:48px;width:auto;height:auto;">
                                    @else
                                        <div style="display:inline-block;background:#f2b94b;color:#172033;border-radius:12px;padding:10px 12px;font-size:16px;font-weight:700;letter-spacing:.5px;">{{ str($brandName)->substr(0, 2)->upper() }}</div>
                                        <span style="margin-left:10px;color:#172033;font-size:15px;font-weight:700;vertical-align:middle;">{{ $brandName }}</span>
                                    @endif
                                </td>
                                <td align="right" style="color:#7b8799;font-size:12px;vertical-align:middle;">Booking confirmation</td>
                            </tr>
                        </table>
                    </td>
                </tr>
                <tr>
                    <td style="background:#ffffff;border:1px solid #e4e9f0;border-radius:18px;overflow:hidden;">
                        <div style="height:6px;background:#172033;"></div>
                        <div style="padding:34px 34px 12px;">
                            <div style="display:inline-block;padding:7px 11px;border-radius:999px;background:{{ $status['background'] }};color:{{ $status['color'] }};font-size:12px;font-weight:700;letter-spacing:.3px;">{{ $status['label'] }}</div>
                            <h1 style="margin:16px 0 10px;color:#172033;font-size:28px;line-height:1.2;letter-spacing:-.5px;">{{ $status['heading'] }}</h1>
                            <p style="margin:0;color:#5c687a;font-size:15px;line-height:1.7;">Hello {{ $customerName }},<br>{{ $status['message'] }}</p>
                        </div>

                        @if($actionUrl)
                            <div style="padding:18px 34px 28px;">
                                <a href="{{ $actionUrl }}" style="display:inline-block;background:#172033;border-radius:9px;color:#ffffff;font-size:14px;font-weight:700;text-decoration:none;padding:14px 20px;">{{ $actionLabel }}</a>
                                @if($actionNote)<p style="margin:12px 0 0;color:#7b8799;font-size:12px;line-height:1.6;">{{ $actionNote }}</p>@endif
                            </div>
                        @endif

                        <div style="margin:0 34px;border-top:1px solid #e8edf2;"></div>
                        <div style="padding:26px 34px 30px;">
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
                                <tr>
                                    <td><p style="margin:0;color:#7b8799;font-size:11px;font-weight:700;letter-spacing:1.2px;text-transform:uppercase;">Booking reference</p><p style="margin:6px 0 0;color:#172033;font-size:18px;font-weight:700;">{{ $reference }}</p></td>
                                    <td align="right"><p style="margin:0;color:#7b8799;font-size:11px;font-weight:700;letter-spacing:1.2px;text-transform:uppercase;">Total</p><p style="margin:6px 0 0;color:#172033;font-size:18px;font-weight:700;">{{ $total }}</p></td>
                                </tr>
                            </table>

                            <h2 style="margin:30px 0 12px;color:#172033;font-size:16px;">Journey details</h2>
                            @foreach($legs as $leg)
                                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="margin-top:10px;border:1px solid #e4e9f0;border-radius:10px;">
                                    <tr>
                                        <td style="padding:15px 16px;">
                                            <p style="margin:0 0 8px;color:#172033;font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:.8px;">{{ $leg['direction'] }} · {{ $leg['date'] }}</p>
                                            <p style="margin:0;color:#5c687a;font-size:13px;line-height:1.65;"><strong style="color:#172033;">From:</strong> {{ $leg['pickup'] }}<br><strong style="color:#172033;">To:</strong> {{ $leg['dropoff'] }}</p>
                                        </td>
                                    </tr>
                                </table>
                            @endforeach

                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="margin-top:18px;">
                                @if($vehicle)<tr><td style="padding:4px 0;color:#7b8799;font-size:13px;">Vehicle</td><td align="right" style="padding:4px 0;color:#172033;font-size:13px;font-weight:700;">{{ $vehicle }}</td></tr>@endif
                                <tr><td style="padding:4px 0;color:#7b8799;font-size:13px;">Passengers</td><td align="right" style="padding:4px 0;color:#172033;font-size:13px;font-weight:700;">{{ $passengers }}</td></tr>
                                @if($luggage !== null)<tr><td style="padding:4px 0;color:#7b8799;font-size:13px;">Luggage</td><td align="right" style="padding:4px 0;color:#172033;font-size:13px;font-weight:700;">{{ $luggage }}</td></tr>@endif
                            </table>

                            <div style="margin-top:22px;padding:16px;background:#f7f9fb;border-radius:10px;">
                                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
                                    <tr><td style="padding:3px 0;color:#7b8799;font-size:13px;">Net amount</td><td align="right" style="padding:3px 0;color:#172033;font-size:13px;">{{ $net }}</td></tr>
                                    @if($vat)
                                        <tr><td style="padding:3px 0;color:#7b8799;font-size:13px;">VAT{{ $vatRate ? ' '.$vatRate : '' }}</td><td align="right" style="padding:3px 0;color:#172033;font-size:13px;">{{ $vat }}</td></tr>
                                    @endif
                                    <tr><td style="padding:11px 0 3px;border-top:1px solid #e4e9f0;color:#172033;font-size:14px;font-weight:700;">Total</td><td align="right" style="padding:11px 0 3px;border-top:1px solid #e4e9f0;color:#172033;font-size:16px;font-weight:700;">{{ $total }}</td></tr>
                                </table>
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td style="padding:22px 10px 0;text-align:center;">
                        <p style="margin:0;color:#7b8799;font-size:12px;line-height:1.7;">Need help with your journey? Reply to this email or contact {{ $companyEmail ?: $brandName }}.</p>
                        <p style="margin:8px 0 0;color:#a0a9b6;font-size:11px;line-height:1.6;">{{ $companyLegalName ?: $brandName }}
                            @if($companyAddress) · {{ $companyAddress }} @endif
                            @if($companyPhone) · {{ $companyPhone }} @endif
                        </p>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
</body>
</html>
