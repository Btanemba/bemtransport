<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>New job application</title>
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
<body style="margin:0; padding:0; background-color:#f1f5f9; -webkit-text-size-adjust:100%;">
    <div style="display:none; max-height:0; overflow:hidden; mso-hide:all;">
        {{ $application->name }} applied for {{ $jobPosting->title }}.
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
                                    <td style="font-family:Arial, Helvetica, sans-serif; font-size:11px; font-weight:700; letter-spacing:1.5px; text-transform:uppercase; color:#15803d;">
                                        New job application
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding-top:8px;">
                                        <div style="width:28px; height:3px; background-color:#22c55e; border-radius:2px; font-size:0; line-height:0;">&nbsp;</div>
                                    </td>
                                </tr>
                            </table>

                            <h1 class="bem-heading" style="margin:20px 0 0; color:#0e2c52; font-family:Arial, Helvetica, sans-serif; font-size:28px; font-weight:800; line-height:1.25;">
                                {{ $jobPosting->title }}
                            </h1>

                            <p style="margin:20px 0 0; color:#334155; font-family:Arial, Helvetica, sans-serif; font-size:15px; line-height:1.7;">
                                A new application was submitted through the BEM Transport website.
                            </p>

                            <!-- Applicant details -->
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin:24px 0 0;">
                                <tr>
                                    <td style="background-color:#f8fafc; border:1px solid #e2e8f0; border-radius:8px; padding:18px;">
                                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="font-family:Arial, Helvetica, sans-serif; font-size:14px; line-height:1.9; color:#334155;">
                                            <tr>
                                                <td width="110" valign="top" style="color:#64748b; font-weight:700;">Name</td>
                                                <td valign="top">{{ $application->name }}</td>
                                            </tr>
                                            <tr>
                                                <td valign="top" style="color:#64748b; font-weight:700;">Email</td>
                                                <td valign="top"><a href="mailto:{{ $application->email }}" style="color:#1f5da8;">{{ $application->email }}</a></td>
                                            </tr>
                                            @if ($application->phone)
                                                <tr>
                                                    <td valign="top" style="color:#64748b; font-weight:700;">Phone</td>
                                                    <td valign="top">{{ $application->phone }}</td>
                                                </tr>
                                            @endif
                                            <tr>
                                                <td valign="top" style="color:#64748b; font-weight:700;">Position</td>
                                                <td valign="top">{{ $jobPosting->title }}@if ($jobPosting->department) &mdash; {{ $jobPosting->department }}@endif</td>
                                            </tr>
                                            <tr>
                                                <td valign="top" style="color:#64748b; font-weight:700;">Received</td>
                                                <td valign="top">{{ $application->created_at->format('j F Y, H:i') }}</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>

                            @if (filled($application->cover_letter))
                                <!-- Cover letter -->
                                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin:24px 0 0;">
                                    <tr>
                                        <td style="background-color:#f8fafc; border:1px solid #e2e8f0; border-left:4px solid #22c55e; border-radius:8px; padding:14px 18px; color:#334155; font-family:Arial, Helvetica, sans-serif; font-size:14px; line-height:1.7; white-space:pre-line;">
                                            <strong style="color:#0e2c52;">Cover letter:</strong><br>
                                            {{ $application->cover_letter }}
                                        </td>
                                    </tr>
                                </table>
                            @endif

                            @if ($application->cv_path)
                                <p style="margin:20px 0 0; color:#334155; font-family:Arial, Helvetica, sans-serif; font-size:14px; line-height:1.7;">
                                    The applicant's CV is attached to this email.
                                </p>
                            @endif

                            <!-- CTA -->
                            <table role="presentation" cellpadding="0" cellspacing="0" border="0" style="margin:32px 0 0;">
                                <tr>
                                    <td align="center" style="background-color:#1f5da8; border-radius:8px;">
                                        <a href="{{ $url }}" target="_blank" style="display:inline-block; padding:15px 36px; color:#ffffff; font-family:Arial, Helvetica, sans-serif; font-size:15px; font-weight:700; text-decoration:none; border-radius:8px;">
                                            View application
                                        </a>
                                    </td>
                                </tr>
                            </table>

                            <hr style="margin:32px 0 24px; border:0; border-top:1px solid #e2e8f0;">

                            <p style="margin:0; color:#94a3b8; font-family:Arial, Helvetica, sans-serif; font-size:12px; line-height:1.7;">
                                You're receiving this email because a job application was submitted on the BEM Transport website. Reply to this email to contact the applicant directly.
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
