<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>New Vendor Inquiry</title>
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
            text-align: left;
            padding: 40px 20px;
        }

        .logo {
            font-size: 24px;
            font-weight: bold;
            color: #09005D;
            text-decoration: none;
            text-align: center;
            display: block;
        }

        .header {
            font-size: 22px;
            font-weight: 600;
            color: #09005D;
            margin-bottom: 20px;
        }

        .info {
            font-size: 14px;
            font-weight: 400;
            color: #09005D;
            line-height: 22px;
        }

        .footer {
            font-size: 14px;
            font-weight: 400;
            color: #09005D;
            margin-top: 20px;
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
    <table width="100%" cellpadding="0" cellspacing="0">
        <tr>
            <td align="center">
                <div class="container">
                    <a href="https://www.amozit.com" class="logo" target="_blank">
                        <h3>AMOZIT</h3>
                    </a>

                    <h2 class="header">New Vendor Inquiry Received</h2>

                    <p class="info">Hello Admin,</p>

                    <p class="info">A new vendor has submitted their interest to partner with <strong>AMOZIT</strong>.
                        Below are the details:</p>

                    <hr>
                    <p class="info"><strong>Name:</strong> {{ $data['name'] }}</p>
                    <p class="info"><strong>Email:</strong> {{ $data['email'] }}</p>
                    <p class="info"><strong>Phone Number:</strong> {{ $data['phone_number'] }}</p>
                    <p class="info"><strong>Service Sector:</strong> {{ $data['sector'] }}</p>
                    <p class="info"><strong>Preferred Date:</strong> {{ $data['booking_date'] }}</p>
                    <p class="info"><strong>Preferred Time:</strong> {{ $data['booking_time'] }}</p>
                    {{-- <p class="info"><strong>Language:</strong> {{ $data['language'] }}</p> --}}
                    <hr>
                    <p class="info">Please follow up with the vendor to confirm the call and discuss the next steps.</p>
                    <p class="footer">
                        Regards,<br>
                        <strong>AMOZIT System</strong>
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