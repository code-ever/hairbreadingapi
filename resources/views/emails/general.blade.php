<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>{{ $subject ?? 'Notification' }}</title>
</head>

<body style="
    margin:0;
    padding:0;
    background:#f4f4f4;
    font-family:Arial, sans-serif;
">

<table width="100%" cellpadding="0" cellspacing="0" style="padding:40px 15px;">
    <tr>
        <td align="center">

            <table width="600" cellpadding="0" cellspacing="0"
                style="
                    background:#ffffff;
                    border-radius:18px;
                    overflow:hidden;
                    box-shadow:0 10px 30px rgba(0,0,0,0.08);
                "
            >

                <!-- HEADER -->
                <tr>
                    <td align="center"
                        style="
                            background:linear-gradient(135deg,#d4af37,#f7d774);
                            padding:40px 20px;
                        "
                    >
                        <img
                            src="{{ asset('logo.png') }}"
                            width="85"
                            style="margin-bottom:15px;"
                        />

                        <h1 style="
                            margin:0;
                            color:#111;
                            font-size:28px;
                        ">
                            {{ config('app.name', 'Company Name') }}
                        </h1>

                        <p style="
                            margin-top:10px;
                            color:#333;
                            font-size:14px;
                        ">
                            Official Notification
                        </p>
                    </td>
                </tr>

                <!-- BODY -->
                <tr>
                    <td style="padding:40px;">

                        <h2 style="
                            margin-top:0;
                            color:#111;
                            font-size:22px;
                        ">
                            {{ $subject ?? 'Hello' }}
                        </h2>

                        <p style="
                            color:#555;
                            font-size:15px;
                            line-height:28px;
                        ">
                            Hello,
                        </p>

                        <div style="
                            color:#555;
                            font-size:15px;
                            line-height:30px;
                        ">
                            {!! nl2br($messageContent ?? 'No message provided.') !!}
                        </div>

                        <!-- OPTIONAL CTA -->
                        @if(!empty($buttonText) && !empty($buttonUrl))
                        <div style="margin-top:30px;">
                            <a href="{{ $buttonUrl }}"
                                style="
                                    display:inline-block;
                                    padding:12px 20px;
                                    background:#111;
                                    color:#fff;
                                    text-decoration:none;
                                    border-radius:8px;
                                "
                            >
                                {{ $buttonText }}
                            </a>
                        </div>
                        @endif

                        <!-- FOOTER NOTE -->
                        <div style="
                            margin-top:35px;
                            padding:20px;
                            background:#fafafa;
                            border-radius:12px;
                        ">
                            <p style="
                                margin:0;
                                color:#888;
                                font-size:13px;
                                line-height:22px;
                            ">
                                This is an automated message from
                                {{ config('app.name') }}.
                                Please do not reply directly to this email.
                            </p>
                        </div>

                    </td>
                </tr>

                <!-- FOOTER -->
                <tr>
                    <td align="center"
                        style="
                            background:#111;
                            padding:25px;
                        "
                    >
                        <p style="
                            margin:0;
                            color:#fff;
                            font-size:14px;
                        ">
                            © {{ date('Y') }} {{ config('app.name') }}
                        </p>

                        <p style="
                            margin-top:8px;
                            color:#aaa;
                            font-size:12px;
                        ">
                            All rights reserved
                        </p>
                    </td>
                </tr>

            </table>

        </td>
    </tr>
</table>

</body>
</html>