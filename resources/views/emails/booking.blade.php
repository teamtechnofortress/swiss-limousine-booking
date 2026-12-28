<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="x-apple-disable-message-reformatting">
    <title>{{ $subject }}</title>
</head>
<body style="margin:0;background:#f4f6f8;color:#142033;font-family:Arial,Helvetica,sans-serif;-webkit-font-smoothing:antialiased;">
<div style="display:none;max-height:0;overflow:hidden;opacity:0;color:transparent;">{{ $preheader }}</div>

<table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background:#f4f6f8;">
    <tr>
        <td align="center" style="padding:28px 12px 44px;">
            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="max-width:680px;">
                <tr>
                    <td style="padding:0 10px 18px;">
                        <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
                            <tr>
                                <td style="vertical-align:middle;">
                                    @if($brandLogo)
                                        <img src="{{ $brandLogo }}" alt="{{ $brandName }}" style="display:block;max-width:190px;max-height:48px;width:auto;height:auto;">
                                    @else
                                        <span style="display:inline-block;background:#f2bd3d;border-radius:10px;color:#142033;font-size:15px;font-weight:700;letter-spacing:.8px;padding:11px 12px;">{{ str($brandName)->substr(0, 2)->upper() }}</span>
                                        <span style="margin-left:10px;color:#142033;font-size:15px;font-weight:700;vertical-align:middle;">{{ $brandName }}</span>
                                    @endif
                                </td>
                                <td align="right" style="color:#7a8797;font-size:11px;font-weight:700;letter-spacing:1.3px;text-transform:uppercase;vertical-align:middle;">Travel receipt</td>
                            </tr>
                        </table>
                    </td>
                </tr>

                <tr>
                    <td style="overflow:hidden;border:1px solid #e2e7ed;border-radius:18px;background:#ffffff;">
                        <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
                            <tr>
                                <td style="height:7px;background:#f2bd3d;font-size:0;line-height:0;">&nbsp;</td>
                            </tr>
                            <tr>
                                <td style="background:#101d30;padding:34px 38px 32px;text-align:center;">
                                    <div style="display:inline-block;width:48px;height:48px;border-radius:50%;background:#3fc765;color:#ffffff;font-size:25px;font-weight:700;line-height:48px;">✓</div>
                                    <p style="margin:17px 0 7px;color:#f2bd3d;font-size:11px;font-weight:700;letter-spacing:2.4px;text-transform:uppercase;">{{ $status['label'] }}</p>
                                    <h1 style="margin:0;color:#ffffff;font-family:Georgia,'Times New Roman',serif;font-size:30px;font-weight:400;line-height:1.25;">{{ $status['heading'] }}</h1>
                                    <p style="margin:10px auto 0;max-width:480px;color:#cbd5e1;font-size:14px;line-height:1.65;">{{ $status['message'] }}</p>
                                </td>
                            </tr>
                        </table>

                        <div style="padding:28px 38px 0;">
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="border:1px solid #bcefc9;border-radius:12px;background:#effcf3;">
                                <tr>
                                    <td style="padding:15px 17px;">
                                        <p style="margin:0 0 5px;color:#4f7660;font-size:10px;font-weight:700;letter-spacing:1.2px;text-transform:uppercase;">Booking reference</p>
                                        <p style="margin:0;color:#142033;font-size:18px;font-weight:700;letter-spacing:.7px;">{{ $reference }}</p>
                                    </td>
                                    <td align="right" style="padding:15px 17px;">
                                        <p style="margin:0 0 5px;color:#4f7660;font-size:10px;font-weight:700;letter-spacing:1.2px;text-transform:uppercase;">Amount paid / due</p>
                                        <p style="margin:0;color:#142033;font-size:18px;font-weight:700;">{{ $total }}</p>
                                    </td>
                                </tr>
                            </table>
                        </div>

                        <div style="padding:30px 38px 34px;">
                            <p style="margin:0 0 14px;color:#142033;font-family:Georgia,'Times New Roman',serif;font-size:22px;">Hello {{ $customerName }},</p>
                            <p style="margin:0;color:#5c697b;font-size:14px;line-height:1.7;">Thank you for choosing {{ $brandName }}. Here is your complete journey receipt and booking information.</p>

                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="margin-top:28px;border-collapse:separate;border-spacing:0;">
                                <tr>
                                    <td colspan="2" style="border-radius:9px 9px 0 0;background:#101d30;padding:12px 16px;color:#ffffff;font-size:11px;font-weight:700;letter-spacing:1.2px;text-transform:uppercase;">Your journey</td>
                                </tr>
                                @foreach($legs as $leg)
                                    <tr>
                                        <td colspan="2" style="border:1px solid #e4e9ef;border-top:0;padding:18px 16px 16px;">
                                            <p style="margin:0 0 14px;color:#b17a00;font-size:11px;font-weight:700;letter-spacing:1.1px;text-transform:uppercase;">{{ $leg['direction'] }} · {{ $leg['date'] }}</p>
                                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
                                                <tr>
                                                    <td width="46%" style="vertical-align:top;">
                                                        <p style="margin:0 0 5px;color:#8793a3;font-size:10px;font-weight:700;letter-spacing:1px;text-transform:uppercase;">Pickup</p>
                                                        <p style="margin:0;color:#142033;font-size:13px;font-weight:700;line-height:1.5;">{{ $leg['pickup'] }}</p>
                                                    </td>
                                                    <td width="8%" align="center" style="color:#f2bd3d;font-size:18px;vertical-align:middle;">→</td>
                                                    <td width="46%" style="vertical-align:top;">
                                                        <p style="margin:0 0 5px;color:#8793a3;font-size:10px;font-weight:700;letter-spacing:1px;text-transform:uppercase;">Drop-off</p>
                                                        <p style="margin:0;color:#142033;font-size:13px;font-weight:700;line-height:1.5;">{{ $leg['dropoff'] }}</p>
                                                    </td>
                                                </tr>
                                            </table>
                                        </td>
                                    </tr>
                                @endforeach
                            </table>

                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="margin-top:20px;border:1px solid #e4e9ef;border-radius:9px;">
                                <tr>
                                    <td colspan="2" style="background:#f8fafc;padding:12px 16px;color:#142033;font-size:11px;font-weight:700;letter-spacing:1.2px;text-transform:uppercase;">Booking details</td>
                                </tr>
                                @if($vehicle)
                                    <tr><td style="border-top:1px solid #edf0f3;padding:11px 16px;color:#7a8797;font-size:13px;">Vehicle</td><td align="right" style="border-top:1px solid #edf0f3;padding:11px 16px;color:#142033;font-size:13px;font-weight:700;">{{ $vehicle }}</td></tr>
                                @endif
                                <tr><td style="border-top:1px solid #edf0f3;padding:11px 16px;color:#7a8797;font-size:13px;">Passengers</td><td align="right" style="border-top:1px solid #edf0f3;padding:11px 16px;color:#142033;font-size:13px;font-weight:700;">{{ $passengers }}</td></tr>
                                @if($luggage !== null)
                                    <tr><td style="border-top:1px solid #edf0f3;padding:11px 16px;color:#7a8797;font-size:13px;">Luggage</td><td align="right" style="border-top:1px solid #edf0f3;padding:11px 16px;color:#142033;font-size:13px;font-weight:700;">{{ $luggage }}</td></tr>
                                @endif
                            </table>

                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="margin-top:20px;border:1px solid #e4e9ef;border-radius:9px;">
                                <tr>
                                    <td colspan="2" style="background:#f8fafc;padding:12px 16px;color:#142033;font-size:11px;font-weight:700;letter-spacing:1.2px;text-transform:uppercase;">Payment summary</td>
                                </tr>
                                <tr><td style="padding:12px 16px 5px;color:#7a8797;font-size:13px;">Net amount</td><td align="right" style="padding:12px 16px 5px;color:#142033;font-size:13px;">{{ $net }}</td></tr>
                                @if($vat)
                                    <tr><td style="padding:5px 16px;color:#7a8797;font-size:13px;">VAT{{ $vatRate ? ' '.$vatRate : '' }}</td><td align="right" style="padding:5px 16px;color:#142033;font-size:13px;">{{ $vat }}</td></tr>
                                @endif
                                <tr><td style="border-top:1px solid #e4e9ef;padding:13px 16px 14px;color:#142033;font-size:15px;font-weight:700;">Total</td><td align="right" style="border-top:1px solid #e4e9ef;padding:13px 16px 14px;color:#142033;font-size:18px;font-weight:700;">{{ $total }}</td></tr>
                            </table>

                            @if($actionUrl)
                                <div style="padding-top:27px;text-align:center;">
                                    <a href="{{ $actionUrl }}" style="display:inline-block;border-radius:8px;background:#f2bd3d;color:#142033;font-size:14px;font-weight:700;text-decoration:none;padding:14px 24px;">{{ $actionLabel }} &nbsp; →</a>
                                    @if($actionNote)
                                        <p style="margin:12px 0 0;color:#7a8797;font-size:12px;line-height:1.6;">{{ $actionNote }}</p>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </td>
                </tr>

                <tr>
                    <td style="padding:22px 12px 0;text-align:center;">
                        <p style="margin:0;color:#667386;font-size:12px;line-height:1.7;">Questions about your journey? Reply to this email or contact {{ $companyEmail ?: $brandName }}.</p>
                        <p style="margin:8px 0 0;color:#9aa5b3;font-size:11px;line-height:1.7;">{{ $companyLegalName ?: $brandName }}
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
