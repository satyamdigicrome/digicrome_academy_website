<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('services.lead_email.subject', 'Thank You for Your Enquiry') }}</title>
</head>
<body style="margin:0;padding:0;background-color:#f3f6fb;font-family:Arial,Helvetica,sans-serif;color:#1f2937;-webkit-text-size-adjust:100%;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color:#f3f6fb;">
        <tr>
            <td align="center" style="padding:32px 16px;">
                <table role="presentation" width="600" cellspacing="0" cellpadding="0" border="0" style="width:100%;max-width:600px;background-color:#ffffff;border-radius:16px;overflow:hidden;box-shadow:0 8px 30px rgba(15,23,42,0.08);">
                    <tr>
                        <td style="background-color:#0f172a;padding:28px 40px;text-align:center;">
                            <div style="font-size:24px;font-weight:700;letter-spacing:0.5px;color:#ffffff;">{{ config('services.lead_email.brand_name', config('app.name', 'Digicrome Academy')) }}</div>
                            <div style="margin-top:6px;font-size:13px;color:#cbd5e1;letter-spacing:1px;text-transform:uppercase;">{{ config('services.lead_email.tagline', 'Your trusted partner') }}</div>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:42px 40px 24px;text-align:center;">
                            <div style="width:72px;height:72px;margin:0 auto 22px;background-color:#e0f2fe;border-radius:50%;line-height:72px;text-align:center;font-size:34px;color:#0369a1;">&#10003;</div>
                            <h1 style="margin:0;font-size:30px;line-height:38px;color:#0f172a;">{{ config('services.lead_email.heading', 'Thank You for Your Interest!') }}</h1>
                            @if(!empty($maildata['name']))
                                <p style="margin:12px 0 0;font-size:17px;line-height:25px;color:#334155;">Hello, {{ $maildata['name'] }}!</p>
                            @endif
                            <p style="margin:16px 0 0;font-size:16px;line-height:26px;color:#475569;">{{ config('services.lead_email.intro', "We have successfully received your enquiry, and we're glad you chose to connect with us.") }}</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:8px 40px 28px;">
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color:#f8fafc;border-left:4px solid #0284c7;border-radius:8px;">
                                <tr>
                                    <td style="padding:22px 24px;font-size:15px;line-height:24px;color:#334155;">{{ config('services.lead_email.message', 'Our team has received your details and will review your request shortly. A member of our team will reach out to you soon to discuss how we can help.') }}</td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:0 40px 34px;">
                            <h2 style="margin:0 0 18px;font-size:19px;line-height:26px;color:#0f172a;">{{ config('services.lead_email.next_steps_heading', 'What happens next?') }}</h2>
                            @php($nextSteps = config('services.lead_email.next_steps', []))
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
                                @foreach($nextSteps as $index => $step)
                                    <tr>
                                        <td width="40" valign="top" style="padding-bottom:14px;font-size:18px;color:#0284c7;font-weight:bold;">{{ sprintf('%02d', $index + 1) }}</td>
                                        <td style="padding-bottom:14px;font-size:15px;line-height:22px;color:#475569;">{{ $step }}</td>
                                    </tr>
                                @endforeach
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:30px 40px;background-color:#0f172a;color:#ffffff;">
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
                                <tr>
                                    <td style="font-size:18px;font-weight:bold;line-height:24px;">{{ config('services.lead_email.brand_name', config('app.name', 'Your Company')) }}</td>
                                </tr>
                                <tr>
                                    <td style="padding-top:10px;font-size:14px;line-height:22px;color:#cbd5e1;">
                                        @if(config('services.lead_email.address')){{ config('services.lead_email.address') }}<br>@endif
                                        @if(config('services.lead_email.contact_email'))<a href="mailto:{{ config('services.lead_email.contact_email') }}" style="color:#7dd3fc;text-decoration:none;">{{ config('services.lead_email.contact_email') }}</a>@endif
                                        @if(config('services.lead_email.phone'))&nbsp;&nbsp;|&nbsp;&nbsp;{{ config('services.lead_email.phone') }}@endif
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:22px 40px;background-color:#e2e8f0;text-align:center;font-size:12px;line-height:19px;color:#64748b;">
                            {{ config('services.lead_email.footer_notice', 'This email was sent because you submitted an enquiry on our website.') }}<br>
                            &copy; {{ date('Y') }} {{ config('services.lead_email.brand_name', config('app.name', 'Your Company')) }}. All rights reserved.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
