<h3>Payment Successful</h3>
<p>Reference: {{ $paymentDetails['data']['reference'] }}</p>
<p>Amount: ₦{{ number_format($paymentDetails['data']['amount'] / 100, 2) }}</p>
