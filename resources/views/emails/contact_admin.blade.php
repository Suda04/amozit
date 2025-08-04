<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>New Contact Inquiry</title>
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
            padding: 40px 30px;
        }
        .logo {
            font-size: 24px;
            font-weight: bold;
            color: #09005D;
            text-decoration: none;
            text-align: center;
            display: block;
            margin-bottom: 20px;
        }
        .heading {
            font-size: 20px;
            font-weight: 600;
            color: #09005D;
            margin-bottom: 10px;
        }
        .info {
            font-size: 14px;
            font-weight: 400;
            color: #333333;
            line-height: 1.6;
        }
        .footer {
            font-size: 14px;
            font-weight: 400;
            color: #09005D;
            margin-top: 30px;
            text-align: center;
        }
        .label {
            font-weight: 600;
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
                    <a href="https://www.amozit.com" class="logo">AMOZIT</a>

                    <p class="heading">New Contact Inquiry Received</p>
                    
                    <p class="info">
                        A new inquiry has been submitted through the <strong>AMOZIT</strong> Contact Us form.
                    </p>
                    <p class="info">
                      Here are the details:

                    </p>

                    <hr>

                    <p class="info"><span class="label">Name:</span> {{ $data['name'] }}</p>
                    <p class="info"><span class="label">Email:</span> {{ $data['email'] }}</p>
                    <p class="info"><span class="label">Message:</span><br>{{ $data['message'] }}</p>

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
