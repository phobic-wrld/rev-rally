<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Contact Message</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto; padding: 20px;">
    <div style="background-color: #f8f9fa; padding: 20px; border-radius: 8px; margin-bottom: 20px;">
        <h1 style="color: #e91e63; margin-bottom: 10px;">New Contact Message</h1>
        <p style="margin-bottom: 20px;">You have received a new message from the Rev&Rally contact form.</p>
    </div>

    <div style="background-color: #fff; padding: 20px; border: 1px solid #ddd; border-radius: 8px;">
        <h2 style="color: #333; margin-bottom: 15px;">Message Details:</h2>

        <div style="margin-bottom: 15px;">
            <strong style="color: #555;">Name:</strong><br>
            <span style="color: #333;">{{ $name }}</span>
        </div>

        <div style="margin-bottom: 15px;">
            <strong style="color: #555;">Email:</strong><br>
            <a href="mailto:{{ $email }}" style="color: #e91e63; text-decoration: none;">{{ $email }}</a>
        </div>

        <div style="margin-bottom: 15px;">
            <strong style="color: #555;">Message:</strong><br>
            <div style="background-color: #f8f9fa; padding: 15px; border-radius: 4px; white-space: pre-wrap;">
                {{ $message }}
            </div>
        </div>
    </div>

    <div style="margin-top: 20px; padding: 15px; background-color: #e3f2fd; border-radius: 4px;">
        <p style="margin: 0; color: #1976d2;">
            This message was sent from the Rev&Rally contact form. You can reply directly to this email or view all messages in your admin panel.
        </p>
    </div>

    <div style="margin-top: 20px; text-align: center; color: #666; font-size: 12px;">
        <p>&copy; {{ date('Y') }} Rev&Rally. All rights reserved.</p>
    </div>
</body>
</html>
