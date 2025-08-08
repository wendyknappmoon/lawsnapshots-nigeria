<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Payment Success</title>
    <style>
        body {
            background-color: #f8f9fa;
            font-family: Arial, sans-serif;
        }
        .success-box {
            max-width: 500px;
            margin: 100px auto;
            background-color: #d4edda;
            color: #155724;
            border: 2px solid #28a745;
            padding: 30px;
            text-align: center;
            border-radius: 0; /* square corners */
        }
        .success-box h2 {
            margin-bottom: 10px;
        }
        .success-box p {
            font-size: 16px;
        }
        .btn-back {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            background-color: #28a745;
            color: white;
            text-decoration: none;
            border-radius: 0;
        }
    </style>
</head>
<body>
    <div class="success-box">
        <h2>🎉 Payment Successful!</h2>
        <p>Thank you for your subscription. Your payment has been processed successfully.</p>
        <a href="{{ url('/') }}" class="btn-back">Go to <span class="ai-home"></span></a>
    </div>
</body>
</html>
