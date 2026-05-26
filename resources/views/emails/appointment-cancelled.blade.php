<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Appointment Cancelled</title>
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
                            background:linear-gradient(135deg,#dc3545,#ff7b7b);
                            padding:40px 20px;
                        "
                    >
                        <img src="{{ asset('logo.png') }}" width="85" style="margin-bottom:15px;" />

                        <h1 style="
                            margin:0;
                            color:#111;
                            font-size:28px;
                        ">
                            Appointment Cancelled
                        </h1>

                        <p style="
                            color:#333;
                            font-size:14px;
                            margin-top:10px;
                        ">
                            We are sorry to inform you
                        </p>
                    </td>
                </tr>

                <!-- BODY -->
                <tr>
                    <td style="padding:40px;">

                        <h2 style="margin-top:0; color:#111;">
                            Hello {{ $appointment->name }},
                        </h2>

                        <p style="
                            color:#555;
                            font-size:15px;
                            line-height:28px;
                        ">
                            Unfortunately, your appointment has been <b>cancelled</b> by the admin.
                        </p>

                        <!-- DETAILS BOX -->
                        <div style="
                            margin-top:25px;
                            padding:20px;
                            background:#fff5f5;
                            border-radius:12px;
                            border:1px solid #ffd6d6;
                        ">

                            <p><b>Date:</b> {{ $appointment->date }}</p>
                            <p><b>Time:</b> {{ $appointment->time }}</p>
                            <p><b>Style:</b> {{ $appointment->style }}</p>
                            <p>
                                <b>Status:</b>
                                <span style="color:#dc3545;font-weight:bold;">
                                    Cancelled
                                </span>
                            </p>

                        </div>

                        <p style="
                            margin-top:25px;
                            color:#555;
                            font-size:15px;
                            line-height:28px;
                        ">
                            We sincerely apologize for any inconvenience caused.
                            Please feel free to reschedule your appointment at your convenience.
                        </p>

                        <div style="margin-top:25px;">
                            <a href="#"
                                style="
                                    display:inline-block;
                                    padding:12px 20px;
                                    background:#111;
                                    color:#fff;
                                    text-decoration:none;
                                    border-radius:8px;
                                "
                            >
                                Book Again
                            </a>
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
                        <p style="color:#fff; margin:0;">
                            © {{ date('Y') }} Your Company
                        </p>

                        <p style="color:#aaa; font-size:12px; margin-top:8px;">
                            We value your time and trust
                        </p>
                    </td>
                </tr>

            </table>

        </td>
    </tr>
</table>

</body>
</html>