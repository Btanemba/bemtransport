<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Your BEM Transport account status</title>
    <!--[if mso]>
    <noscript><xml><o:OfficeDocumentSettings><o:PixelsPerInch>96</o:PixelsPerInch></o:OfficeDocumentSettings></xml></noscript>
    <![endif]-->
    <style>
        @media only screen and (max-width: 620px) {
            .bem-container { width: 100% !important; }
            .bem-body { padding: 32px 24px !important; }
            .bem-header { padding: 28px 24px !important; }
            .bem-heading { font-size: 24px !important; }
        }
    </style>
</head>
@php
    use App\Models\Person;

    $content = match ($status) {
        Person::STATUS_APPROVED => [
            'eyebrow' => 'Account approved',
            'eyebrowColor' => '#15803d',
            'barColor' => '#22c55e',
            'heading' => 'Welcome aboard!',
            'body' => 'Great news — your BEM Transport account has been approved. You can now log in to your dashboard, request a bus card and use all passenger services.',
            'cta' => 'Go to my dashboard',
        ],
        Person::STATUS_MORE_INFO => [
            'eyebrow' => 'More information needed',
            'eyebrowColor' => '#b45309',
            'barColor' => '#fbbf24',
            'heading' => 'We need a few more details',
            'body' => 'We reviewed your account but need some additional information before we can approve it. Please read the message below, then update your profile.',
            'cta' => 'Update my profile',
        ],
        Person::STATUS_VISIT_OFFICE => [
            'eyebrow' => 'Visit required',
            'eyebrowColor' => '#1d4ed8',
            'barColor' => '#3b82f6',
            'heading' => 'Please visit our office',
            'body' => 'To complete your registration we need to see you in person. Please visit a BEM Transport office with your identification document.',
            'cta' => null,
        ],
        Person::STATUS_REJECTED => [
            'eyebrow' => 'Application update',
            'eyebrowColor' => '#b91c1c',
            'barColor' => '#ef4444',
            'heading' => 'Your account was not approved',
            'body' => 'Unfortunately we were unable to approve your BEM Transport account application. If you believe this is a mistake, please contact a BEM Transport office.',
            'cta' => null,
        ],
        default => [
            'eyebrow' => 'Account status',
            'eyebrowColor' => '#b45309',
            'barColor' => '#fbbf24',
            'heading' => 'Your account is under review',
            'body' => 'Your BEM Transport account is being reviewed by our team. We will let you know as soon as the review is complete.',
            'cta' => null,
        ],
    };
@endphp
<body style="margin:0; padding:0; background-color:#f1f5f9; -webkit-text-size-adjust:100%;">
    <div style="display:none; max-height:0; overflow:hidden; mso-hide:all;">
        {{ $content['heading'] }} &mdash; an update on your BEM Transport account.
    </div>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#f1f5f9;">
        <tr>
            <td align="center" style="padding:40px 16px;">
                <table role="presentation" class="bem-container" width="600" cellpadding="0" cellspacing="0" border="0" style="width:600px; max-width:600px;">

                    <!-- Header -->
                    <tr>
                        <td class="bem-header" style="background-color:#0e2c52; border-radius:14px 14px 0 0; padding:32px 44px;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                                <tr>
                                    <td width="42" valign="middle">
                                        <table role="presentation" cellpadding="0" cellspacing="0" border="0">
                                            <tr>
                                                <td align="center" width="40" height="40" style="width:40px; height:40px; border:1px solid #ffffff; border-radius:8px; color:#ffffff; font-family:Arial, Helvetica, sans-serif; font-size:17px; font-weight:800; line-height:40px; text-align:center;">B</td>
                                            </tr>
                                        </table>
                                    </td>
                                    <td valign="middle" style="padding-left:12px; color:#ffffff; font-family:Arial, Helvetica, sans-serif; font-size:19px; font-weight:800; letter-spacing:0.2px;">BEM Transport</td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Body -->
                    <tr>
                        <td class="bem-body" style="background-color:#ffffff; border-radius:0 0 14px 14px; padding:44px;">

                            <table role="presentation" cellpadding="0" cellspacing="0" border="0">
                                <tr>
                                    <td style="font-family:Arial, Helvetica, sans-serif; font-size:11px; font-weight:700; letter-spacing:1.5px; text-transform:uppercase; color:{{ $content['eyebrowColor'] }};">
                                        {{ $content['eyebrow'] }}
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding-top:8px;">
                                        <div style="width:28px; height:3px; background-color:{{ $content['barColor'] }}; border-radius:2px; font-size:0; line-height:0;">&nbsp;</div>
                                    </td>
                                </tr>
                            </table>

                            <h1 class="bem-heading" style="margin:20px 0 0; color:#0e2c52; font-family:Arial, Helvetica, sans-serif; font-size:28px; font-weight:800; line-height:1.25;">
                                {{ $content['heading'] }}
                            </h1>

                            <p style="margin:20px 0 0; color:#334155; font-family:Arial, Helvetica, sans-serif; font-size:15px; line-height:1.7;">
                                Hello {{ $name }},
                            </p>
                            <p style="margin:14px 0 0; color:#334155; font-family:Arial, Helvetica, sans-serif; font-size:15px; line-height:1.7;">
                                {{ $content['body'] }}
                            </p>

                            @if (filled($note))
                                <!-- Message from the team -->
                                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin:24px 0 0;">
                                    <tr>
                                        <td style="background-color:#f8fafc; border:1px solid #e2e8f0; border-left:4px solid {{ $content['barColor'] }}; border-radius:8px; padding:14px 18px; color:#334155; font-family:Arial, Helvetica, sans-serif; font-size:14px; line-height:1.7;">
                                            <strong style="color:#0e2c52;">Message from our team:</strong><br>
                                            {{ $note }}
                                        </td>
                                    </tr>
                                </table>
                            @endif

                            @if ($content['cta'])
                                <!-- CTA -->
                                <table role="presentation" cellpadding="0" cellspacing="0" border="0" style="margin:32px 0 0;">
                                    <tr>
                                        <td align="center" style="background-color:#1f5da8; border-radius:8px;">
                                            <a href="{{ $url }}" target="_blank" style="display:inline-block; padding:15px 36px; color:#ffffff; font-family:Arial, Helvetica, sans-serif; font-size:15px; font-weight:700; text-decoration:none; border-radius:8px;">
                                                {{ $content['cta'] }}
                                            </a>
                                        </td>
                                    </tr>
                                </table>
                            @endif

                            <hr style="margin:32px 0 24px; border:0; border-top:1px solid #e2e8f0;">

                            <p style="margin:0; color:#94a3b8; font-family:Arial, Helvetica, sans-serif; font-size:12px; line-height:1.7;">
                                You're receiving this email because the status of your BEM Transport account changed to <strong style="color:#64748b;">{{ $statusLabel }}</strong>. If you have any questions, please contact a BEM Transport office.
                            </p>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td align="center" style="padding:28px 20px 0;">
                            <p style="margin:0; color:#94a3b8; font-family:Arial, Helvetica, sans-serif; font-size:12px; line-height:1.8;">
                                Moving communities forward<br>
                                &copy; {{ date('Y') }} BEM Transport Liberia Limited. All rights reserved.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
