<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Contact Form Submission</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 600px;
            margin: 20px auto;
            background: #ffffff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #ffffff;
            padding: 30px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
        }
        .content {
            padding: 30px;
        }
        .info-row {
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid #e0e0e0;
        }
        .info-row:last-child {
            border-bottom: none;
        }
        .label {
            font-weight: bold;
            color: #667eea;
            display: block;
            margin-bottom: 5px;
        }
        .value {
            color: #333;
        }
        .message-box {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            border-left: 4px solid #667eea;
        }
        .footer {
            background: #f8f9fa;
            padding: 20px;
            text-align: center;
            font-size: 12px;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🔔 New Contact Form Submission</h1>
            <p style="margin: 5px 0 0 0; font-size: 14px;">EB Filing Experts</p>
        </div>

        <div class="content">
            <div class="info-row">
                <span class="label">👤 Name:</span>
                <span class="value">{{ $contactData['name'] }}</span>
            </div>

            <div class="info-row">
                <span class="label">📧 Email:</span>
                <span class="value">
                    <a href="mailto:{{ $contactData['email'] }}" style="color: #667eea; text-decoration: none;">
                        {{ $contactData['email'] }}
                    </a>
                </span>
            </div>

            @if(!empty($contactData['phone']))
            <div class="info-row">
                <span class="label">📞 Phone:</span>
                <span class="value">
                    <a href="tel:{{ $contactData['phone'] }}" style="color: #667eea; text-decoration: none;">
                        {{ $contactData['phone'] }}
                    </a>
                </span>
            </div>
            @endif

            @if(!empty($contactData['visa_type']))
            <div class="info-row">
                <span class="label">🛂 Visa Type:</span>
                <span class="value">{{ $contactData['visa_type'] }}</span>
            </div>
            @endif

            <div class="info-row">
                <span class="label">📋 Subject:</span>
                <span class="value">{{ $contactData['subject'] }}</span>
            </div>

            <div class="info-row">
                <span class="label">💬 Message:</span>
                <div class="message-box">
                    {{ $contactData['message'] }}
                </div>
            </div>

            <div class="info-row" style="border: none;">
                <span class="label">🕐 Submitted At:</span>
                <span class="value">{{ now()->format('F j, Y - g:i A') }} CST</span>
            </div>
        </div>

        <div class="footer">
            <p>This email was sent from the EB Filing Experts contact form.</p>
            <p style="margin: 5px 0;">
                <a href="mailto:{{ $contactData['email'] }}" style="color: #667eea; text-decoration: none;">
                    Click here to reply directly to {{ $contactData['name'] }}
                </a>
            </p>
        </div>
    </div>
</body>
</html>
