@extends('emails.layout', ['subject' => 'Payment Received — Awaiting Verification'])
@section('content')
    <h1>Payment Received — We're On It! ⏳</h1>
    <p>Hi <strong>{{ $user->name }}</strong>,</p>
    <p>We have successfully received your payment submission. Our verification team will review your transaction within <strong>24 hours</strong>.</p>
    <div class="alert alert-warning">
        <strong>⏳ Status: Awaiting Admin Verification</strong><br>
        You'll receive an email immediately once your payment is confirmed.
    </div>
    <p><strong>Your Payment Details:</strong></p>
    <table class="info-table">
        <tr><td class="label">Amount</td><td><strong>${{ number_format($payment->amount, 2) }}</strong></td></tr>
        <tr><td class="label">Currency</td><td>{{ strtoupper($payment->currency) }}</td></tr>
        <tr><td class="label">Transaction Hash</td><td style="font-family:monospace;font-size:13px;word-break:break-all;">{{ $payment->tx_hash }}</td></tr>
        <tr><td class="label">Submitted</td><td>{{ $payment->created_at->format('M d, Y \a\t H:i') }}</td></tr>
        <tr><td class="label">Status</td><td><span class="badge badge-pending">Awaiting Verification</span></td></tr>
    </table>
    <div class="btn-wrapper">
        <a href="{{ url('/dashboard') }}" class="btn-primary">Track Status on Dashboard</a>
    </div>
    <hr class="divider">
    <p style="font-size:13px;color:#94a3b8;">If your payment was submitted in error, contact our support team immediately with your transaction ID.</p>
    <p>Best regards,<br><strong>{{ \App\Helpers\Branding::name() }}</strong></p>
@endsection
