<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Subscription Confirmation</title>
</head>
<body>
    <h2>Hello {{ $user->name }},</h2>

    <p>You have successfully subscribed to the <strong>{{ $plan->title }}</strong> plan.</p>

    <p>
        Your invoice and receipt are attached to this email as PDF files.
    </p>

    <p>Thank you for choosing us!</p>
</body>
</html>
