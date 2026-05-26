<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        New Appointment Booking
    </title>
</head>

<body style="
    margin:0;
    padding:0;
    background:#f4f4f4;
    font-family:Arial,sans-serif;
">

    <table
        width="100%"
        cellpadding="0"
        cellspacing="0"
        style="padding:40px 15px;"
    >
        <tr>
            <td align="center">

                <table
                    width="650"
                    cellpadding="0"
                    cellspacing="0"
                    style="
                        background:#ffffff;
                        border-radius:20px;
                        overflow:hidden;
                        box-shadow:0 10px 40px rgba(0,0,0,0.08);
                    "
                >

                    <!-- HEADER -->
                    <tr>
                        <td
                            align="center"
                            style="
                                background:linear-gradient(
                                    135deg,
                                    #d4af37,
                                    #f7d774
                                );
                                padding:45px 30px;
                            "
                        >

                            <img
                                src="{{ asset('logo.png') }}"
                                alt="Logo"
                                width="90"
                                style="
                                    display:block;
                                    margin-bottom:18px;
                                "
                            >

                            <h1 style="
                                margin:0;
                                color:#111111;
                                font-size:32px;
                                font-weight:700;
                            ">
                                Company Name
                            </h1>

                            <p style="
                                margin-top:12px;
                                color:#333333;
                                font-size:15px;
                                line-height:24px;
                            ">
                                New appointment booking notification
                            </p>

                        </td>
                    </tr>

                    <!-- BODY -->
                    <tr>
                        <td style="padding:45px 35px;">

                            <h2 style="
                                margin-top:0;
                                color:#111111;
                                font-size:26px;
                            ">
                                New Appointment Received
                            </h2>

                            <p style="
                                color:#666666;
                                font-size:16px;
                                line-height:30px;
                            ">
                                A customer has successfully booked
                                a new appointment.
                            </p>

                            <!-- INFO CARD -->
                            <table
                                width="100%"
                                cellpadding="0"
                                cellspacing="0"
                                style="
                                    margin-top:30px;
                                    background:#fafafa;
                                    border-radius:16px;
                                    border:1px solid #eeeeee;
                                "
                            >

                                <tr>
                                    <td style="padding:30px;">

                                        <table
                                            width="100%"
                                            cellpadding="0"
                                            cellspacing="0"
                                        >

                                            <tr>
                                                <td
                                                    style="
                                                        padding-bottom:18px;
                                                        font-size:15px;
                                                        color:#888888;
                                                    "
                                                >
                                                    Customer Name
                                                </td>

                                                <td
                                                    align="right"
                                                    style="
                                                        padding-bottom:18px;
                                                        font-size:15px;
                                                        font-weight:600;
                                                        color:#111111;
                                                    "
                                                >
                                                    {{ $appointment->name }}
                                                </td>
                                            </tr>

                                            <tr>
                                                <td
                                                    style="
                                                        padding-bottom:18px;
                                                        font-size:15px;
                                                        color:#888888;
                                                    "
                                                >
                                                    Email Address
                                                </td>

                                                <td
                                                    align="right"
                                                    style="
                                                        padding-bottom:18px;
                                                        font-size:15px;
                                                        font-weight:600;
                                                        color:#111111;
                                                    "
                                                >
                                                    {{ $appointment->email }}
                                                </td>
                                            </tr>

                                            <tr>
                                                <td
                                                    style="
                                                        padding-bottom:18px;
                                                        font-size:15px;
                                                        color:#888888;
                                                    "
                                                >
                                                    Phone Number
                                                </td>

                                                <td
                                                    align="right"
                                                    style="
                                                        padding-bottom:18px;
                                                        font-size:15px;
                                                        font-weight:600;
                                                        color:#111111;
                                                    "
                                                >
                                                    {{ $appointment->phone }}
                                                </td>
                                            </tr>

                                            <tr>
                                                <td
                                                    style="
                                                        padding-bottom:18px;
                                                        font-size:15px;
                                                        color:#888888;
                                                    "
                                                >
                                                    Appointment Date
                                                </td>

                                                <td
                                                    align="right"
                                                    style="
                                                        padding-bottom:18px;
                                                        font-size:15px;
                                                        font-weight:600;
                                                        color:#111111;
                                                    "
                                                >
                                                    {{ $appointment->date }}
                                                </td>
                                            </tr>

                                            <tr>
                                                <td
                                                    style="
                                                        padding-bottom:18px;
                                                        font-size:15px;
                                                        color:#888888;
                                                    "
                                                >
                                                    Appointment Time
                                                </td>

                                                <td
                                                    align="right"
                                                    style="
                                                        padding-bottom:18px;
                                                        font-size:15px;
                                                        font-weight:600;
                                                        color:#111111;
                                                    "
                                                >
                                                    {{ $appointment->time }}
                                                </td>
                                            </tr>

                                            <tr>
                                                <td
                                                    style="
                                                        padding-bottom:18px;
                                                        font-size:15px;
                                                        color:#888888;
                                                    "
                                                >
                                                    Service Style
                                                </td>

                                                <td
                                                    align="right"
                                                    style="
                                                        padding-bottom:18px;
                                                        font-size:15px;
                                                        font-weight:600;
                                                        color:#111111;
                                                    "
                                                >
                                                    {{ $appointment->style }}
                                                </td>
                                            </tr>

                                            <tr>
                                                <td
                                                    style="
                                                        font-size:15px;
                                                        color:#888888;
                                                    "
                                                >
                                                    Status
                                                </td>

                                                <td
                                                    align="right"
                                                    style="
                                                        font-size:15px;
                                                        font-weight:700;
                                                        color:#d4af37;
                                                    "
                                                >
                                                    {{ $appointment->status }}
                                                </td>
                                            </tr>

                                        </table>

                                    </td>
                                </tr>

                            </table>

                            <!-- MESSAGE -->
                            @if($appointment->message)

                            <div style="
                                margin-top:30px;
                                padding:25px;
                                background:#fafafa;
                                border-radius:16px;
                                border:1px solid #eeeeee;
                            ">

                                <h3 style="
                                    margin-top:0;
                                    color:#111111;
                                    font-size:18px;
                                ">
                                    Customer Message
                                </h3>

                                <p style="
                                    margin-bottom:0;
                                    color:#666666;
                                    font-size:15px;
                                    line-height:28px;
                                ">
                                    {{ $appointment->message }}
                                </p>

                            </div>

                            @endif

                        </td>
                    </tr>

                    <!-- FOOTER -->
                    <tr>
                        <td
                            align="center"
                            style="
                                background:#111111;
                                padding:30px;
                            "
                        >

                            <p style="
                                margin:0;
                                color:#ffffff;
                                font-size:15px;
                            ">
                                © {{ date('Y') }} Company Name
                            </p>

                            <p style="
                                margin-top:10px;
                                color:#bbbbbb;
                                font-size:13px;
                            ">
                                Premium Appointment Management
                            </p>

                        </td>
                    </tr>

                </table>

            </td>
        </tr>
    </table>

</body>
</html>