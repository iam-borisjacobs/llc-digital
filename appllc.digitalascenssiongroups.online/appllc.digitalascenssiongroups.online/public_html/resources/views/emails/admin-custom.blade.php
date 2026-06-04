@extends('emails.layout', ['subject' => $customSubject])
@section('content')
    <h1>{{ $customSubject }}</h1>
    <p>Hi <strong>{{ $user->name }}</strong>,</p>
    <div style="font-size:15px;line-height:1.75;color:#334155;">
        {!! nl2br(e($customMessage)) !!}
    </div>
    <div class="btn-wrapper">
        <a href="{{ url('/dashboard') }}" class="btn-primary">Go to Dashboard</a>
    </div>
    <hr class="divider">
    <p style="font-size:13px;color:#94a3b8;">This message was sent to you by the {{ \App\Helpers\Branding::name() }} admin team.</p>
    <p>Best regards,<br><strong>DAG Admin Team</strong></p>
@endsection
