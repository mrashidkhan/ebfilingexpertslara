<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Form Submission</title>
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
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            text-align: center;
            border-radius: 10px 10px 0 0;
        }
        .content {
            padding: 20px;
        }
        .field {
            margin-bottom: 15px;
            padding: 10px;
            background: #f8f9fa;
            border-left: 4px solid #667eea;
            border-radius: 5px;
        }
        .field-label {
            font-weight: bold;
            color: #667eea;
            margin-bottom: 5px;
        }
        .field-value {
            color: #333;
        }
        .footer {
            text-align: center;
            padding: 20px;
            color: #666;
            font-size: 12px;
            border-top: 1px solid #ddd;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2 style="margin: 0;">🔔 New Contact Form Submission</h2>
            <p style="margin: 5px 0 0 0;">EB Filing Experts</p>
        </div>

        <div class="content">
            <p>You have received a new contact form submission from your website.</p>

            <div class="field">
                <div class="field-label">👤 Name:</div>
                <div class="field-value">{{ $contactData['name'] }}</div>
            </div>

            <div class="field">
                <div class="field-label">📧 Email:</div>
                <div class="field-value"><a href="mailto:{{ $contactData['email'] }}">{{ $contactData['email'] }}</a></div>
            </div>

            @if(!empty($contactData['phone']))
            <div class="field">
                <div class="field-label">📱 Phone:</div>
                <div class="field-value"><a href="tel:{{ $contactData['phone'] }}">{{ $contactData['phone'] }}</a></div>
            </div>
            @endif

            @if(!empty($contactData['visa_type']))
            <div class="field">
                <div class="field-label">🛂 Visa Type:</div>
                <div class="field-value">{{ $contactData['visa_type'] }}</div>
            </div>
            @endif

            <div class="field">
                <div class="field-label">📋 Subject:</div>
                <div class="field-value">{{ $contactData['subject'] }}</div>
            </div>

            <div class="field">
                <div class="field-label">💬 Message:</div>
                <div class="field-value">{{ $contactData['message'] }}</div>
            </div>

            <div class="field">
                <div class="field-label">🕒 Submitted At:</div>
                <div class="field-value">{{ now()->format('F j, Y g:i A') }} CST</div>
            </div>
        </div>

        <div class="footer">
            <p><strong>EB Filing Experts</strong></p>
            <p>Dallas, TX 75234</p>
            <p>Phone: +1 (214) 679-6818</p>
            <p>Email: info@ebfilingexperts.com</p>
        </div>
    </div>
</body>
</html>
