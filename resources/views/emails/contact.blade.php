<!DOCTYPE html>
<html>
<head>
    <title>New Contact Form Submission</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
        }
        .container {
            width: 80%;
            margin: 0 auto;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 8px;
            background-color: #f9f9f9;
        }
        .header {
            background-color: #0d6efd;
            color: white;
            padding: 10px 20px;
            border-radius: 8px 8px 0 0;
            text-align: center;
        }
        .content {
            padding: 20px;
        }
        .footer {
            text-align: center;
            margin-top: 20px;
            font-size: 0.8em;
            color: #777;
        }
        .detail-item {
            margin-bottom: 10px;
        }
        .detail-item strong {
            display: inline-block;
            width: 100px; /* Adjust as needed */
            vertical-align: top;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>New Contact Form Submission</h2>
        </div>
        <div class="content">
            <p>You have received a new message from your website contact form:</p>

            <div class="detail-item">
                <strong>Name:</strong> {{ $contactName }}
            </div>
            <div class="detail-item">
                <strong>Email:</strong> {{ $contactEmail }}
            </div>
            <div class="detail-item">
                <strong>Subject:</strong> {{ $contactSubject ?? 'N/A' }}
            </div>
            <div class="detail-item">
                <strong>Message:</strong>
                <p style="white-space: pre-wrap;">{{ $contactMessage }}</p>
            </div>
        </div>
        <div class="footer">
            <p>This email was sent from {{ config('app.name') }} contact form.</p>
        </div>
    </div>
</body>
</html>
