<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Appointment Confirmed</title>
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
                            background:linear-gradient(135deg,#28a745,#7ee787);
                            padding:40px 20px;
                        "
                    >
                        <img src="{{ asset('logo.png') }}" width="85" style="margin-bottom:15px;" />

                        <h1 style="
                            margin:0;
                            color:#111;
                            font-size:28px;
                        ">
                            Appointment Confirmed
                        </h1>

                        <p style="
                            color:#333;
                            font-size:14px;
                            margin-top:10px;
                        ">
                            We are happy to serve you 🎉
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
                            Great news! Your appointment has been <b>confirmed successfully</b>.
                            Below are your appointment details:
                        </p>

                        <!-- DETAILS BOX -->
                        <div style="
                            margin-top:25px;
                            padding:20px;
                            background:#f9f9f9;
                            border-radius:12px;
                            border:1px solid #eee;
                        ">

                            <p><b>Date:</b> {{ $appointment->date }}</p>
                            <p><b>Time:</b> {{ $appointment->time }}</p>
                            <p><b>Style:</b> {{ $appointment->style }}</p>
                            <p><b>Status:</b> <span style="color:green;">Confirmed</span></p>

                        </div>

                        <p style="
                            margin-top:25px;
                            color:#555;
                            font-size:15px;
                            line-height:28px;
                        ">
                            Please arrive on time. If you need to reschedule,
                            kindly contact our support team.
                        </p>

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
                            Thank you for choosing us
                        </p>
                    </td>
                </tr>

            </table>

        </td>
    </tr>
</table>

</body>
</html>