<!DOCTYPE html>
<html lang="en" xmlns:v="urn:schemas-microsoft-com:vml" xmlns:o="urn:schemas-microsoft-com:office:office">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="x-apple-disable-message-reformatting">
    <meta name="color-scheme" content="light dark">
    <meta name="supported-color-schemes" content="light dark">
    <title>Verify your email address</title>
    <!--[if mso]>
    <noscript>
        <xml>
            <o:OfficeDocumentSettings>
                <o:PixelsPerInch>96</o:PixelsPerInch>
            </o:OfficeDocumentSettings>
        </xml>
    </noscript>
    <![endif]-->
    <style>
        html,
        body {
            margin: 0 !important;
            padding: 0 !important;
            height: 100% !important;
            width: 100% !important;
        }

        * {
            -ms-text-size-adjust: 100%;
            -webkit-text-size-adjust: 100%;
        }

        table,
        td {
            mso-table-lspace: 0pt !important;
            mso-table-rspace: 0pt !important;
            border-collapse: collapse !important;
        }

        img {
            -ms-interpolation-mode: bicubic;
            border: 0;
            height: auto;
            line-height: 100%;
            outline: none;
            text-decoration: none;
        }

        a {
            text-decoration: none;
        }

        .code-cell {
            letter-spacing: 12px;
            font-variant-ligatures: none;
        }

        @media only screen and (max-width: 620px) {
            .wrapper {
                width: 100% !important;
                padding-left: 16px !important;
                padding-right: 16px !important;
            }

            .card {
                padding: 28px 22px !important;
            }

            .code-cell {
                font-size: 30px !important;
                letter-spacing: 9px !important;
            }
        }

        @media (prefers-color-scheme: dark) {
            .page {
                background-color: #0b1020 !important;
            }

            .card {
                background-color: #141a2e !important;
            }

            .text-primary {
                color: #f4f6fb !important;
            }

            .text-muted {
                color: #a6adc4 !important;
            }

            .code-box {
                background-color: #1e2540 !important;
                border-color: #2d3557 !important;
            }

            .terms-box {
                background-color: #1a2038 !important;
                border-color: #2d3557 !important;
            }

            .term-badge {
                background-color: #2d3557 !important;
                color: #c7cde8 !important;
            }

            .divider {
                border-color: #232a44 !important;
            }

            .footer {
                color: #7d86a1 !important;
            }
        }
    </style>
</head>

<body
    style="margin:0; padding:0; background-color:#f2f4f8; -webkit-font-smoothing:antialiased;"
    class="page">
    <div style="display:none; max-height:0; overflow:hidden; mso-hide:all;">
        Your Netflow Academy verification code is {{ $code }}. It expires in {{ $expiresInMinutes }} minutes.
    </div>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0"
        style="background-color:#f2f4f8;" class="page">
        <tr>
            <td align="center" style="padding:32px 12px;">

                <table role="presentation" width="600" cellpadding="0" cellspacing="0" border="0"
                    class="wrapper" style="width:600px; max-width:600px;">
                    <tr>
                        <td align="center" style="padding-bottom:22px;">
                            <span
                                style="display:inline-block; font-family:'Segoe UI',Roboto,Helvetica,Arial,sans-serif; font-size:15px; font-weight:700; letter-spacing:2.2px; text-transform:uppercase; color:#5b6478;"
                                class="text-muted">
                                NETFLOW&nbsp;ACADEMY
                            </span>
                        </td>
                    </tr>

                    <tr>
                        <td class="card"
                            style="background-color:#ffffff; border-radius:16px; padding:44px 44px 40px; box-shadow:0 1px 3px rgba(16,24,40,0.07), 0 12px 32px rgba(16,24,40,0.07);">

                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                                <tr>
                                    <td align="center" style="padding-bottom:26px;">
                                        <div
                                            style="width:56px; height:56px; line-height:56px; border-radius:50%; background-color:#fffbeb; border:1px solid #fde68a; font-size:26px; text-align:center;">
                                            ✉️
                                        </div>
                                    </td>
                                </tr>

                                <tr>
                                    <td align="center" style="padding-bottom:10px;">
                                        <h1
                                            style="margin:0; font-family:'Segoe UI',Roboto,Helvetica,Arial,sans-serif; font-size:24px; line-height:32px; font-weight:700; color:#101828;"
                                            class="text-primary">
                                            Confirm your email address
                                        </h1>
                                    </td>
                                </tr>

                                <tr>
                                    <td align="center" style="padding-bottom:28px;">
                                        <p
                                            style="margin:0; font-family:'Segoe UI',Roboto,Helvetica,Arial,sans-serif; font-size:15px; line-height:24px; color:#5b6478;"
                                            class="text-muted">
                                            Hi {{ $user->name }}, you're almost in. Enter the code below on the
                                            verification screen to activate your Netflow Academy account.
                                        </p>
                                    </td>
                                </tr>

                                <tr>
                                    <td align="center" style="padding-bottom:12px;">
                                        <table role="presentation" cellpadding="0" cellspacing="0" border="0"
                                            style="width:100%;">
                                            <tr>
                                                <td align="center" class="code-box"
                                                    style="background-color:#f7f8fb; border:1px solid #e6e9f0; border-radius:12px; padding:22px 16px;">
                                                    <div
                                                        style="font-family:'Consolas','SF Mono',Menlo,Roboto Mono,monospace; font-size:38px; line-height:46px; font-weight:700; letter-spacing:12px; color:#101828; margin:0; padding-left:12px;"
                                                        class="text-primary code-cell">
                                                        {{ $code }}
                                                    </div>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>

                                <tr>
                                    <td align="center" style="padding-bottom:30px;">
                                        <p
                                            style="margin:0; font-family:'Segoe UI',Roboto,Helvetica,Arial,sans-serif; font-size:13px; line-height:20px; color:#8a93a8;"
                                            class="text-muted">
                                            This code expires in <strong
                                                style="color:#5b6478;">{{ $expiresInMinutes }} minutes</strong>.
                                            You can request a new one at any time.
                                        </p>
                                    </td>
                                </tr>

                                <tr>
                                    <td style="padding:0 0 26px 0;">
                                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
                                            border="0">
                                            <tr>
                                                <td style="border-top:1px solid #e6e9f0;" class="divider"></td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>

                                <tr>
                                    <td style="padding-bottom:22px;">
                                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
                                            border="0" class="terms-box"
                                            style="background-color:#fafbfd; border:1px solid #e6e9f0; border-radius:12px;">
                                            <tr>
                                                <td style="padding:20px 20px 6px 20px;">
                                                    <p
                                                        style="margin:0; font-family:'Segoe UI',Roboto,Helvetica,Arial,sans-serif; font-size:13px; line-height:20px; font-weight:700; letter-spacing:0.4px; text-transform:uppercase; color:#5b6478;"
                                                        class="text-muted">
                                                        Terms &amp; Conditions
                                                    </p>
                                                </td>
                                            </tr>

                                            <tr>
                                                <td style="padding:6px 20px 4px 20px;">
                                                    <p
                                                        style="margin:0 0 10px; font-family:'Segoe UI',Roboto,Helvetica,Arial,sans-serif; font-size:13px; line-height:20px; color:#5b6478;"
                                                        class="text-muted">
                                                        By creating an account with Netflow Academy, you acknowledge
                                                        that you have read, understood, and agree to the following
                                                        terms and conditions.
                                                    </p>
                                                </td>
                                            </tr>

                                            <tr>
                                                <td style="padding:0 20px;">
                                                    <table role="presentation" width="100%" cellpadding="0"
                                                        cellspacing="0" border="0">

                                                        <tr>
                                                            <td width="26" valign="top"
                                                                style="padding:7px 0 7px 0;">
                                                                <span class="term-badge"
                                                                    style="display:inline-block; width:20px; height:20px; line-height:20px; text-align:center; border-radius:50%; background-color:#eef1f7; font-family:'Segoe UI',Roboto,Helvetica,Arial,sans-serif; font-size:11px; font-weight:700; color:#5b6478;">1</span>
                                                            </td>
                                                            <td valign="top"
                                                                style="padding:7px 0 7px 10px; font-family:'Segoe UI',Roboto,Helvetica,Arial,sans-serif; font-size:13px; line-height:20px; color:#5b6478;"
                                                                class="text-muted">
                                                                <strong style="color:#101828;"
                                                                    class="text-primary">Non-Refundable Policy.</strong>
                                                                The admission fee is non-refundable once booking or full
                                                                payment is made and enrollment is confirmed.
                                                            </td>
                                                        </tr>

                                                        <tr>
                                                            <td width="26" valign="top" style="padding:7px 0 7px 0;">
                                                                <span class="term-badge"
                                                                    style="display:inline-block; width:20px; height:20px; line-height:20px; text-align:center; border-radius:50%; background-color:#eef1f7; font-family:'Segoe UI',Roboto,Helvetica,Arial,sans-serif; font-size:11px; font-weight:700; color:#5b6478;">2</span>
                                                            </td>
                                                            <td valign="top"
                                                                style="padding:7px 0 7px 10px; font-family:'Segoe UI',Roboto,Helvetica,Arial,sans-serif; font-size:13px; line-height:20px; color:#5b6478;"
                                                                class="text-muted">
                                                                <strong style="color:#101828;"
                                                                    class="text-primary">Attendance Policy.</strong>
                                                                Must attend all classes. Regular attendance is mandatory
                                                                for successful course completion.
                                                            </td>
                                                        </tr>

                                                        <tr>
                                                            <td width="26" valign="top" style="padding:7px 0 7px 0;">
                                                                <span class="term-badge"
                                                                    style="display:inline-block; width:20px; height:20px; line-height:20px; text-align:center; border-radius:50%; background-color:#eef1f7; font-family:'Segoe UI',Roboto,Helvetica,Arial,sans-serif; font-size:11px; font-weight:700; color:#5b6478;">3</span>
                                                            </td>
                                                            <td valign="top"
                                                                style="padding:7px 0 7px 10px; font-family:'Segoe UI',Roboto,Helvetica,Arial,sans-serif; font-size:13px; line-height:20px; color:#5b6478;"
                                                                class="text-muted">
                                                                <strong style="color:#101828;"
                                                                    class="text-primary">Assignment Submission.</strong>
                                                                Homework must be submitted for each class on time to track
                                                                your progress.
                                                            </td>
                                                        </tr>

                                                        <tr>
                                                            <td width="26" valign="top" style="padding:7px 0 7px 0;">
                                                                <span class="term-badge"
                                                                    style="display:inline-block; width:20px; height:20px; line-height:20px; text-align:center; border-radius:50%; background-color:#eef1f7; font-family:'Segoe UI',Roboto,Helvetica,Arial,sans-serif; font-size:11px; font-weight:700; color:#5b6478;">4</span>
                                                            </td>
                                                            <td valign="top"
                                                                style="padding:7px 0 7px 10px; font-family:'Segoe UI',Roboto,Helvetica,Arial,sans-serif; font-size:13px; line-height:20px; color:#5b6478;"
                                                                class="text-muted">
                                                                <strong style="color:#101828;"
                                                                    class="text-primary">Practical Learning.</strong>
                                                                Hands-on practice is essential. Theory alone won't make you
                                                                an expert.
                                                            </td>
                                                        </tr>

                                                        <tr>
                                                            <td width="26" valign="top" style="padding:7px 0 7px 0;">
                                                                <span class="term-badge"
                                                                    style="display:inline-block; width:20px; height:20px; line-height:20px; text-align:center; border-radius:50%; background-color:#eef1f7; font-family:'Segoe UI',Roboto,Helvetica,Arial,sans-serif; font-size:11px; font-weight:700; color:#5b6478;">5</span>
                                                            </td>
                                                            <td valign="top"
                                                                style="padding:7px 0 7px 10px; font-family:'Segoe UI',Roboto,Helvetica,Arial,sans-serif; font-size:13px; line-height:20px; color:#5b6478;"
                                                                class="text-muted">
                                                                <strong style="color:#101828;"
                                                                    class="text-primary">Guidelines Compliance.</strong>
                                                                All academy guidelines and instructions must be followed
                                                                throughout the course.
                                                            </td>
                                                        </tr>

                                                        <tr>
                                                            <td width="26" valign="top" style="padding:7px 0 7px 0;">
                                                                <span class="term-badge"
                                                                    style="display:inline-block; width:20px; height:20px; line-height:20px; text-align:center; border-radius:50%; background-color:#eef1f7; font-family:'Segoe UI',Roboto,Helvetica,Arial,sans-serif; font-size:11px; font-weight:700; color:#5b6478;">6</span>
                                                            </td>
                                                            <td valign="top"
                                                                style="padding:7px 0 7px 10px; font-family:'Segoe UI',Roboto,Helvetica,Arial,sans-serif; font-size:13px; line-height:20px; color:#5b6478;"
                                                                class="text-muted">
                                                                <strong style="color:#101828;"
                                                                    class="text-primary">Patience &amp; Commitment.</strong>
                                                                Be patient for minimum 6 months to 1 year. Success takes
                                                                time and dedication.
                                                            </td>
                                                        </tr>

                                                        <tr>
                                                            <td width="26" valign="top" style="padding:7px 0 7px 0;">
                                                                <span class="term-badge"
                                                                    style="display:inline-block; width:20px; height:20px; line-height:20px; text-align:center; border-radius:50%; background-color:#eef1f7; font-family:'Segoe UI',Roboto,Helvetica,Arial,sans-serif; font-size:11px; font-weight:700; color:#5b6478;">7</span>
                                                            </td>
                                                            <td valign="top"
                                                                style="padding:7px 0 7px 10px; font-family:'Segoe UI',Roboto,Helvetica,Arial,sans-serif; font-size:13px; line-height:20px; color:#5b6478;"
                                                                class="text-muted">
                                                                <strong style="color:#101828;"
                                                                    class="text-primary">Daily Practice.</strong>
                                                                Dedicate minimum 3 to 5 hours daily for practice to
                                                                achieve the best results.
                                                            </td>
                                                        </tr>

                                                    </table>
                                                </td>
                                            </tr>

                                            <tr>
                                                <td style="padding:12px 20px 18px 20px;">
                                                    <p
                                                        style="margin:0; font-family:'Segoe UI',Roboto,Helvetica,Arial,sans-serif; font-size:12px; line-height:19px; color:#8a93a8;"
                                                        class="text-muted">
                                                        By creating your account, you confirm your acceptance of
                                                        these terms.
                                                    </p>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>

                                <tr>
                                    <td style="padding-bottom:8px;">
                                        <p
                                            style="margin:0 0 6px; font-family:'Segoe UI',Roboto,Helvetica,Arial,sans-serif; font-size:13px; line-height:21px; color:#8a93a8;"
                                            class="text-muted">
                                            Didn't create this account? You can safely ignore this email — no account
                                            will be activated without the code above.
                                        </p>
                                        <p
                                            style="margin:0; font-family:'Segoe UI',Roboto,Helvetica,Arial,sans-serif; font-size:13px; line-height:21px; color:#8a93a8;"
                                            class="text-muted">
                                            For your security, never share this code with anyone. Netflow Academy
                                            staff will never ask you for it.
                                        </p>
                                    </td>
                                </tr>
                            </table>

                        </td>
                    </tr>

                    <tr>
                        <td align="center" style="padding-top:26px;">
                            <p
                                style="margin:0 0 6px; font-family:'Segoe UI',Roboto,Helvetica,Arial,sans-serif; font-size:12px; line-height:18px; color:#8a93a8;"
                                class="footer">
                                Sent to {{ $user->email }} · Netflow Academy
                            </p>
                            <p
                                style="margin:0; font-family:'Segoe UI',Roboto,Helvetica,Arial,sans-serif; font-size:12px; line-height:18px; color:#a4abbd;"
                                class="footer">
                                This is an automated message, please do not reply.
                            </p>
                        </td>
                    </tr>
                </table>

            </td>
        </tr>
    </table>
</body>

</html>
