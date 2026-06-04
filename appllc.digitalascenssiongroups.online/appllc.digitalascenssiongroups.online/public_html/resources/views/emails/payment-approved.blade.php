@extends('emails.layout', ['subject' => 'Payment Approved'])
@section('content')
    <h1>Payment Approved — Your LLC is Now Active! 🎉</h1>
    <p>Hi <strong>{{ $user->name }}</strong>,</p>
    <p>Great news — your payment has been <strong>verified and approved</strong>. Your Wyoming LLC formation process is now <strong>officially underway</strong>.</p>
    <div class="alert alert-success">
        <strong>✅ Status: Approved</strong><br>
        Our filing team has begun processing your Wyoming LLC. You will receive milestone updates via email.
    </div>
    <p><strong>Payment Summary:</strong></p>
    <table class="info-table">
        <tr><td class="label">Amount</td><td><strong>${{ number_format($payment->amount, 2) }}</strong></td></tr>
        <tr><td class="label">Currency</td><td>{{ strtoupper($payment->currency) }}</td></tr>
        <tr><td class="label">Transaction ID</td><td style="font-family:monospace;font-size:13px;word-break:break-all;">{{ $payment->tx_hash }}</td></tr>
        <tr><td class="label">Approved</td><td>{{ $payment->updated_at->format('M d, Y \a\t H:i') }}</td></tr>
        <tr><td class="label">Status</td><td><span class="badge badge-approved">✅ Approved</span></td></tr>
    </table>
    <p>Our team will file your Articles of Organization with the Wyoming Secretary of State. Once filed, your official documents will be uploaded to your dashboard.</p>
    <div class="btn-wrapper">
        <a href="{{ url('/dashboard') }}" class="btn-primary">View Your Dashboard →</a>
    </div>
    <hr class="divider">
    <p style="font-size:13px;color:#94a3b8;">Thank you for choosing {{ \App\Helpers\Branding::name() }} as your LLC formation partner.</p>
    <p>Congratulations,<br><strong>The DAG Team</strong></p>
@endsection
