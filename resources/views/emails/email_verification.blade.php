<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Registration is Complete</title>
    <style>
        body {
            font-family: Georgia, serif;
            margin: 0;
            padding: 20px;
            background-color: #eef1f5;
            color: #444;
        }
        .container {
            max-width: 650px;
            margin: 20px auto;
            background-color: #ffffff;
            border-radius: 6px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            overflow: hidden;
            border-top: 5px solid #5a5a5a; /* Subtle header line */
        }
        .header {
            padding: 30px;
            text-align: center;
            background-color: #fdfdfd;
            border-bottom: 1px solid #eee;
        }
        .header img {
            max-width: 180px;
            margin-bottom: 15px;
        }
        .header h1 {
            margin: 0;
            font-size: 26px;
            color: #333;
            font-weight: normal;
        }
        .content {
            padding: 30px;
            line-height: 1.7;
            font-size: 15px;
            color: #555;
        }
        .content p {
            margin-bottom: 18px;
        }
        .resources-list {
            list-style: none;
            padding: 0;
            margin: 25px 0;
            border-top: 1px dashed #eee;
            border-bottom: 1px dashed #eee;
            padding: 20px 0;
        }
        .resources-list li {
            margin-bottom: 10px;
        }
        .resources-list a {
            color: #4CAF50; /* A pleasant green for links */
            text-decoration: none;
            font-weight: bold;
            font-size: 16px;
            transition: color 0.3s ease;
        }
        .resources-list a:hover {
            color: #388E3C;
        }
        .signature {
            padding: 25px 30px 30px;
            border-top: 1px solid #eee;
            font-size: 14px;
            color: #666;
        }
        .signature a {
            color: #4CAF50;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <img src="{{ public_path('assets/logo.jpeg') }}" alt="OBES">
            <h1>Welcome Aboard,{{$user['fulname']}}!</h1>
        </div>
        <div class="content">
            <p>Dear {{$user['fulname']}},</p>
            <p>Thank you for registering on our platform! To complete your registration and activate your account, please click the link below to verify your email address:</p>

            <ul class="resources-list">
                <li><a href="{{$urlVerifyEmail}}">Click Here</a></li>
            </ul>
            <p>If you're having trouble clicking the verification link, you can copy and paste the URL below into your web browser: 
                <br>

                Full Verification URL: <a href="{{$urlVerifyEmail}}"> {{$urlVerifyEmail}} </a>
                <br>

                <small style="color: red">This link will expire in 1hours for security reasons. If you did not sign up for an account, please disregard this email. </small>
            </p>
        </div>
        <div class="signature">
            <p>Should you require any assistance, please do not hesitate to contact us at hello@obesitybes.com </p>
            <p>Sincerely,</p>
            <a href="https://obesitybes.com/">The OBES Team</a>
        </div>
    </div>
</body>
</html>
