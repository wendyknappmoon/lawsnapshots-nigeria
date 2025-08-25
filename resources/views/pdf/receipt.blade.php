<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Receipt</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; margin: 0; padding: 0; }
        .header { background: #59bcbf; color: white; padding: 20px; text-align: center; }
        .company-info, .client-info { width: 48%; display: inline-block; vertical-align: top; }
        .clearfix::after { content: ""; display: table; clear: both; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: center; }
        th { background-color: #f2f2f2; }
        .totals { margin-top: 20px; width: 100%; }
        .totals td { padding: 8px; text-align: right; }
        .footer { margin-top: 30px; font-size: 11px; text-align: center; color: #666; }
        .logo { max-height: 60px; margin-bottom: 10px; }
    </style>
</head>
<body>
    <div class="header">
        {{-- <img src="{{ $message->embed(public_path('header logo.png')) }}" alt="Law Snapshots" style="height: 30px;"> --}}
        {{-- <img src="{{ $logoCid }}" alt="Law Snapshots" style="height: 30px;"> --}}
        <img src="data:image/png;base64,{{ $logo }}" alt="Law Snapshots" style="height:40px;">


        <h1>PAYMENT RECEIPT</h1>
    </div>

    <div class="clearfix" style="padding: 20px;">
        <div class="company-info">
            <strong>Your Company Name</strong><br>
            14256 Street Name<br>
            City, State Zip Code<br>
            Email: {{$user->email}}<br>
            Website: {{ config('app.url') }}
        </div>
        <div class="client-info">
            <strong>Billed To</strong><br>
            {{ $user->name }}<br>
            {{ $user->email }}
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>ITEM</th>
                <th>DESCRIPTION</th>
                <th>PAID AMOUNT</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>{{ $plan->id }}</td>
                <td>{{ $plan->title }} Subscription</td>
                <td>₦ {{ number_format($plan->price, 2) }}</td>
            </tr>
        </tbody>
    </table>

    <table class="totals">
        <tr>
            <td style="width:80%">Total Paid</td>
            <td><strong>₦ {{ number_format($plan->price, 2) }}</strong></td>
        </tr>
    </table>

    <div class="footer">
        <p>This receipt confirms your payment was successfully received.</p>
        <p>Thank you for choosing us!</p>
    </div>
</body>
</html>
