<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Thank You for Contacting Us</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body {
            font-family: Arial, Poppins, Helvetica, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }
        .container {
            max-width: 475px;
            margin: auto;
            background-color: #ffffff;
            border: 1px solid #e5e5e5;
            box-shadow: 0px 8px 15px #00000029;
            border-radius: 8px;
            text-align: center;
            padding: 40px 20px;
        }
        .logo {
            font-size: 24px;
            font-weight: bold;
            color: #09005D;
            text-decoration: none;
        }
        .header {
            font-size: 22px;
            font-weight: 600;
            color: #09005D;
            margin-bottom: 15px;
        }
        .message {
            font-size: 14px;
            font-weight: 400;
            color: #09005D;
            line-height: 22px;
            margin: 15px 0;
            text-align: left;
        }
        .footer {
            font-size: 14px;
            font-weight: 400;
            color: #09005D;
            margin-top: 30px;
        }
        hr {
            border: none;
            border-top: 1px solid #ddd;
            margin: 20px 0;
        }
         .copyright {
            font-size: 12px;
            color: #999999;
            margin-top: 20px;
            text-align: center;

         }
    </style>
</head>
<body>
    <table border="0" cellpadding="0" cellspacing="0" width="100%">
        <tr>
            <td align="center">
                <div class="container">
                    <a href="https://amozit.com" class="logo" target="_blank">
                        <h3>AMOZIT</h3>
                    </a>

                    <h2 class="header">Dear {{ $data['name'] }},</h2>

                    <div class="message">
                        <p>Thank you for reaching out to <strong>AMOZIT</strong>!</p>
                        <p>We have received your message and our team will get back to you shortly.</p>

                        <p>Here's a copy of your message for your reference:</p>

                        <hr>

                        <p><strong>Name:</strong> {{ $data['name'] }}</p>
                        <p><strong>Email:</strong> {{ $data['email'] }}</p>
                        <p><strong>Message:</strong><br>{{ $data['message'] }}</p>

                        <hr>

                        <p>If your inquiry is urgent, feel free to contact us directly using the information on our website.</p>
                    
                    
                    </div>

                    <p class="footer">
                        Thank you for choosing AMOZIT.<br>
                        Warm regards,<br>
                        <strong>Team AMOZIT</strong><br>
                        <a href="https://amozit.com" style="color: #09005D;">www.amozit.com</a>
                    </p>

                    <p class="copyright">
                        Copyright © Amozit. All rights reserved by Amozit.
                    </p>
                </div>
            </td>
        </tr>
    </table>
</body>
</html>