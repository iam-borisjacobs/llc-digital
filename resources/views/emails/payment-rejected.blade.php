@extends('emails.layout', ['subject' => 'Payment Not Verified'])
@section('content')
    <h1>Payment Could Not Be Verified ⚠️</h1>
    <p>Hi <strong>{{ $user->name }}</strong>,</p>
    <p>Unfortunately, our team was <strong>unable to verify</strong> your recent payment submission. Your payment status has been updated to <strong>rejected</strong>.</p>
    <div class="alert alert-danger">
        <strong>❌ Status: Rejected</strong><br>
        Please review the details below and re-submit a corrected payment.
    </div>
    <p><strong>Payment Details:</strong></p>
    <table class="info-table">
        <tr><td class="label">Amount</td><td>${{ number_format($payment->amount, 2) }}</td></tr>
        <tr><td class="label">Currency</td><td>{{ strtoupper($payment->currency) }}</td></tr>
        <tr><td class="label">Transaction ID</td><td style="font-family:monospace;font-size:13px;word-break:break-all;">{{ $payment->tx_hash }}</td></tr>
        <tr><td class="label">Status</td><td><span class="badge badge-rejected">❌ Rejected</span></td></tr>
    </table>
    <p><strong>Common reasons for rejection:</strong></p>
    <ul style="color:#475569;font-size:14px;line-height:1.8;padding-left:20px;margin:0 0 16px 0;">
        <li>Incorrect transaction hash submitted</li>
        <li>Payment screenshot was unclear or invalid</li>
        <li>Amount sent did not match the required amount</li>
        <li>Payment was sent to an incorrect wallet address</li>
    </ul>
    <div class="btn-wrapper">
        <a href="{{ url('/payment') }}" class="btn-danger">Re-Submit Payment →</a>
    </div>
    <hr class="divider">
    <p style="font-size:13px;color:#94a3b8;">If you believe this decision is incorrect, reply to this email with your transaction details and we will investigate promptly.</p>
    <p>Regards,<br><strong>The DAG Support Team</strong></p>
@endsection
