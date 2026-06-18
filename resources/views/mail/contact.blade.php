<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email Template</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            margin: 0;
            padding: 0;
        }

        .email-container {
            max-width: 600px;
            margin: 30px auto;
            background-color: #ffffff;
            border: 1px solid #dddddd;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .email-header {
            background-color: b0d135;
            color: #ffffff;
            text-align: center;
            padding: 20px;
        }

        .email-header h1 {
            margin: 0;
            font-size: 24px;
        }

        .email-body {
            padding: 20px;
        }

        .email-body .detail {
            margin-bottom: 15px;
        }

        .email-body .detail span {
            font-weight: bold;
            color: #333333;
        }

        .email-footer {
            text-align: center;
            background-color: #f9f9f9;
            padding: 10px;
            font-size: 12px;
            color: #777777;
        }

        .email-footer a {
            color: #007BFF;
            text-decoration: none;
        }

        .email-footer a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>
    <div class="email-container">
        <div class="email-header">
            <h1>New Contact Form Submission</h1>
        </div>
        <div class="email-body">
            <div class="detail">
                <span>Name:</span>
                <h4>{{ $name }}</h4>
            </div>
            <div class="detail">
                <span>Email:</span>
                <h4>{{ $email }}</h4>
            </div>
            <div class="detail">
                <span>Phone Number:</span>
                <h4>{{ $phone_number }}</h4>
            </div>
            <div class="detail">
                <span>Subject:</span>
                <h4>{{ $subject }}</h4>
            </div>
            <div class="detail">
                <span>Message:</span>
                <p>
                    {{ $message }}
                </p>
            </div>

        </div>
        <div class="email-footer">
            <p>Thank you for contacting us!</p>
            <p><a href="{{ env('URL') }}">Visit our website</a></p>
        </div>
    </div>
</body>

</html>
