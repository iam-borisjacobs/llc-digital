@extends('emails.layout', ['subject' => 'Welcome to {{ \App\Helpers\Branding::abbr() }} for Business'])
@section('content')
    <h1>Welcome to {{ \App\Helpers\Branding::abbr() }} for Business, {{ $user->name }}! 🎉</h1>

    <p>Thank you for joining {{ \App\Helpers\Branding::name() }}. We help digital asset investors register Wyoming LLCs — the gold standard structure for crypto-native businesses.</p>

    <div class="alert alert-info">
        <strong>✅ Your account is created.</strong> You're just a few steps away from having a fully registered LLC.
    </div>

    <p><strong>Here's what happens next:</strong></p>

    <table class="info-table">
        <tr><td class="label">Step 1</td><td>Complete the LLC formation questionnaire (takes ~5 minutes)</td></tr>
        <tr><td class="label">Step 2</td><td>Submit your one-time formation payment</td></tr>
        <tr><td class="label">Step 3</td><td>Our team verifies and begins your Wyoming LLC filing</td></tr>
        <tr><td class="label">Step 4</td><td>Receive your official documents via your dashboard</td></tr>
    </table>

    <div class="btn-wrapper">
        <a href="{{ $verifyUrl }}" class="btn-primary">Verify Email & Go to Dashboard →</a>
    </div>

    <hr class="divider">
    <p style="font-size:13px; color:#94a3b8;">If you have any questions, reply to this email or reach out to our support team.</p>
    <p>Welcome aboard,<br><strong>The DAG Team</strong></p>
@endsection
