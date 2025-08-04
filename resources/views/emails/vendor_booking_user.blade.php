<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Vendor Registration</title>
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
            font-size: 24px;
            font-weight: 600;
            color: #09005D;
            margin-bottom: 15px;
        }
        .message {
            font-size: 14px;
            font-weight: 400;
            color: #09005D;
            line-height: 20px;
            margin-bottom: 10px;
            text-align: left;
        }
        .details {
            text-align: left;
            margin-top: 10px;
            margin-bottom: 10px;
            border-top: 1px solid #ccc;
            border-bottom: 1px solid #ccc;
            padding: 10px 0;
        }
        .footer {
            font-size: 14px;
            font-weight: 400;
            color: #09005D;
            margin-top: 20px;
            text-align: center;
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

<table width="100%" border="0" cellspacing="0" cellpadding="0">
    <tr>
        <td align="center">
            <div class="container">
                <a href="https://amozit.com" class="logo" target="_blank"><h3>AMOZIT</h3></a>

                <h2 class="header">Dear {{ $data['name'] }},</h2>

                <p class="message">Thank you for expressing interest in becoming a vendor with <strong>AMOZIT</strong>!</p>

                <p class="message">We’re excited to learn more about your services in the “<strong>{{ $data['sector'] }}</strong>” category. Our team has received your details and will contact you soon to confirm your scheduled call.</p>

                <p class="message">Here’s a summary of your submitted information:</p>
                <div class="details">
                    <p class="message"><strong>Name:</strong> {{ $data['name'] }}</p>
                    <p class="message"><strong>Email:</strong> {{ $data['email'] }}</p>
                    <p class="message"><strong>Phone Number:</strong> {{ $data['phone_number'] }}</p>
                    <p class="message"><strong>Service Sector:</strong> {{ $data['sector'] }}</p>
                    <p class="message"><strong>Preferred Date:</strong> {{ $data['booking_date'] }}</p>
                    <p class="message"><strong>Preferred Time:</strong> {{ $data['booking_time'] }}</p>
                </div>

                <p class="message">We look forward to connecting and exploring opportunities to work together.</p>

                <p class="footer">
                    Best regards,<br>
                    <strong>Team AMOZIT</strong><br>
                    <a href="https://www.amozit.com" target="_blank">www.amozit.com</a>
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
