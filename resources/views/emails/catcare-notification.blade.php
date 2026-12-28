<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $mailSubject }}</title>
</head>
<body style="margin:0;padding:24px;background:#f5f5ff;font-family:Arial,Helvetica,sans-serif;color:#2a2a4a;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:600px;margin:0 auto;background:#ffffff;border-radius:20px;border:1px solid #d5d2ec;overflow:hidden;">
        <tr>
            <td style="padding:20px 28px;background:#6e56cf;color:#ffffff;">
                <strong style="font-size:18px;letter-spacing:-0.01em;">{{ config('app.name', 'BCR Petcare') }}</strong>
                <div style="font-size:12px;opacity:0.9;margin-top:4px;">BCR Petcare &amp; Shop</div>
            </td>
        </tr>
        <tr>
            <td style="padding:24px 28px;">
                <p style="margin:0 0 12px 0;font-size:14px;">Halo <strong>{{ $recipientName }}</strong>,</p>
                <h1 style="margin:0 0 12px 0;font-size:18px;color:#2a2a4a;">{{ $headline }}</h1>
                <p style="margin:0 0 18px 0;font-size:14px;line-height:1.6;color:#59597a;">{{ $bodyText }}</p>

                @if (!empty($details))
                    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background:#f5f5ff;border-radius:12px;border:1px solid #e0e0f0;margin-bottom:20px;">
                        @foreach ($details as $row)
                            <tr>
                                <td style="padding:10px 14px;font-size:12px;color:#59597a;border-bottom:1px solid #e0e0f0;width:40%;">{{ $row['label'] }}</td>
                                <td style="padding:10px 14px;font-size:12px;font-weight:bold;color:#2a2a4a;border-bottom:1px solid #e0e0f0;">{{ $row['value'] }}</td>
                            </tr>
                        @endforeach
                    </table>
                @endif

                @if (!empty($actionLabel) && !empty($actionUrl))
                    <p style="margin:20px 0;">
                        <a href="{{ $actionUrl }}" style="display:inline-block;padding:12px 22px;background:#6e56cf;color:#ffffff;text-decoration:none;border-radius:999px;font-size:13px;font-weight:bold;">
                            {{ $actionLabel }}
                        </a>
                    </p>
                @endif

                <p style="margin:24px 0 0 0;font-size:11px;color:#6c6c8a;border-top:1px solid #e0e0f0;padding-top:14px;">
                    Email ini dikirim otomatis oleh sistem BCR Petcare. Bila membutuhkan bantuan, silakan hubungi klinik kami.
                </p>
            </td>
        </tr>
    </table>
</body>
</html>
