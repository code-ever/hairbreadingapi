<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Message Received</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            background: #f6f7fb;
            font-family: Arial, Helvetica, sans-serif;
            color: #333;
        }

        .container {
            max-width: 600px;
            margin: 40px auto;
            background: #ffffff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        }

        .header {
            background: linear-gradient(135deg, #111827, #4f46e5);
            color: #fff;
            padding: 25px;
            text-align: center;
        }

        .header h1 {
            margin: 0;
            font-size: 20px;
        }

        .content {
            padding: 25px;
        }

        .greeting {
            font-size: 16px;
            margin-bottom: 15px;
        }

        .box {
            background: #f9fafb;
            border-left: 4px solid #4f46e5;
            padding: 15px;
            border-radius: 8px;
            margin: 15px 0;
        }

        .label {
            font-weight: bold;
            color: #111827;
        }

        .message {
            background: #fff;
            border: 1px solid #e5e7eb;
            padding: 12px;
            border-radius: 8px;
            margin-top: 10px;
            white-space: pre-line;
        }

        .footer {
            text-align: center;
            font-size: 12px;
            color: #6b7280;
            padding: 20px;
            background: #f3f4f6;
        }

        .btn {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 18px;
            background: #4f46e5;
            color: #fff;
            text-decoration: none;
            border-radius: 8px;
            font-size: 14px;
        }
    </style>
</head>

<body>

<div class="container">

    <!-- HEADER -->
    <div class="header">
        <h1>Cynthia African Hair Braiding</h1>
    </div>

    <!-- CONTENT -->
    <div class="content">

        <p class="greeting">
            Hello <strong>{{ $messageData['name'] }}</strong>,
        </p>

        <p>
           Cynthia African Hair Braiding Beauty Supply and Collection
        </p>

        <div class="box">
            <p><span class="label"></span> {{ $messageData['subject'] ?? 'No Subject' }}</p>
            <!-- <p><span class="label">Style:</span> {{ $messageData['style'] ?? 'N/A' }}</p> -->
        </div>

        <div class="box">
            <div class="message">
                {{ $messageData['message'] }}
            </div>
        </div>

        <a href="http://10.83.90.148:8080/" class="btn">Visit Our Website</a>

    </div>

    <!-- FOOTER -->
    <div class="footer">
        © {{ date('Y') }} Cynthia African Hair Braiding Beauty Supply and Collection. All rights reserved.
    </div>

</div>

</body>
</html>