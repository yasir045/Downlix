<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Downlix Support Reply</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            color: #333;
            background-color: #ffffff;
        }
        .email-wrapper {
            max-width: 650px;
            margin: 40px auto;
            background-color: #ffffff;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.05);
            border-top: 5px solid #ff4081; /* pink accent top */
            border-bottom: 5px solid #ff4081; /* pink accent bottom */
        }
        .header {
            padding: 30px 20px;
            text-align: center;
            background-color: transparent;
        }
        .header img {
            width: 200px; /* increased logo size */
        }
        .content {
            padding: 30px 35px;
        }
        .content h2 {
            color: #ff4081; /* pink accent for greeting */
            margin-top: 0;
            font-size: 24px;
        }
        .content p {
            font-size: 16px;
            line-height: 1.6;
            margin: 15px 0;
        }
        .footer {
            padding: 20px;
            text-align: center;
            font-size: 1em;
            color: #ff4081; /* pink text for Downlix Team */
            background-color: #ffffff; /* keep clean */
            font-weight: bold;
        }
        @media (max-width: 670px) {
            .email-wrapper {
                margin: 20px;
            }
            .content {
                padding: 20px;
            }
            .content h2 {
                font-size: 22px;
            }
        }
    </style>
</head>
<body>
    <div class="email-wrapper">
        <div class="header">
            <img src="https://downlix.com/img/logo.png" alt="Downlix Logo">
        </div>
        <div class="content">
            <h2>Hello {{ $userName }},</h2>
            <p>Thank you for contacting us regarding <strong>"{{ $subject }}"</strong>.</p>
            <p>{{ $replyMessage }}</p>
            <p>If you have any further questions or need assistance, feel free to reply directly to this email. We’re always happy to help!</p>
        </div>
        <div class="footer">
            Downlix Team
        </div>
    </div>
</body>
</html>
