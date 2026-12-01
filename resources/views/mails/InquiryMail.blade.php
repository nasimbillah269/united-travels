@php($inquiry = $datas['inquiry'])
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8" />
    <title>{{ $inquiry->typeLabel() }} — {{ $inquiry->reference }}</title>
</head>
<body style="margin:0;background:#F4F8FC;font-family:Arial,Helvetica,sans-serif;color:#06294D;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="padding:24px 0;">
        <tr><td align="center">
            <table role="presentation" width="600" cellpadding="0" cellspacing="0" style="background:#fff;border-radius:12px;overflow:hidden;">
                <tr><td style="background:#06294D;color:#fff;padding:20px 28px;">
                    <strong style="font-size:18px;">United Travels</strong><br>
                    <span style="color:#7fd6c3;font-size:13px;">New {{ $inquiry->typeLabel() }}</span>
                </td></tr>
                <tr><td style="padding:24px 28px;">
                    <p style="margin:0 0 16px;font-size:15px;">Reference: <strong>{{ $inquiry->reference }}</strong></p>
                    <table role="presentation" width="100%" cellpadding="8" cellspacing="0" style="border-collapse:collapse;font-size:14px;">
                        @foreach([
                            'Name' => $inquiry->name, 'Mobile / WhatsApp' => $inquiry->phone, 'Email' => $inquiry->email,
                            'Service' => $inquiry->service, 'Destination' => $inquiry->destination, 'Category' => $inquiry->category,
                            'Age' => $inquiry->age, 'Qualification' => $inquiry->qualification, 'Experience' => $inquiry->experience,
                        ] as $label => $value)
                            @if($value)
                            <tr><td style="border-bottom:1px solid #e6edf5;color:#5b6b80;width:40%;">{{ $label }}</td><td style="border-bottom:1px solid #e6edf5;">{{ $value }}</td></tr>
                            @endif
                        @endforeach
                        @foreach($inquiry->details ?? [] as $label => $value)
                            <tr><td style="border-bottom:1px solid #e6edf5;color:#5b6b80;">{{ ucwords(str_replace('_', ' ', $label)) }}</td><td style="border-bottom:1px solid #e6edf5;">{{ $value }}</td></tr>
                        @endforeach
                    </table>
                    @if($inquiry->message)
                    <p style="margin:18px 0 6px;color:#5b6b80;font-size:13px;">Message</p>
                    <p style="margin:0;font-size:14px;line-height:1.6;">{!! nl2br(e($inquiry->message)) !!}</p>
                    @endif
                </td></tr>
            </table>
        </td></tr>
    </table>
</body>
</html>
