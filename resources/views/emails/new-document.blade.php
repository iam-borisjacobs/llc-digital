@extends('emails.layout', ['subject' => 'New Document Available — ' . $document->title])
@section('content')
    <h1>New Document Available 📄</h1>
    <p>Hi <strong>{{ $user->name }}</strong>,</p>
    <p>Your account manager has uploaded a new document to your {{ \App\Helpers\Branding::abbr() }} for Business dashboard. Please log in to view and download it.</p>
    <div class="alert alert-info">
        <strong>📁 {{ $document->title }}</strong><br>
        @if($document->file_size)
            File size: {{ $document->file_size_formatted }}
        @endif
        &nbsp;· Uploaded {{ $document->created_at->format('M d, Y') }}
    </div>
    <p>You can access all your documents from the <strong>Documents</strong> tab on your dashboard.</p>
    <div class="btn-wrapper">
        <a href="{{ url('/dashboard') }}" class="btn-primary">View My Documents →</a>
    </div>
    <hr class="divider">
    <p style="font-size:13px;color:#94a3b8;">If you were not expecting this document, please contact our support team.</p>
    <p>Best regards,<br><strong>{{ \App\Helpers\Branding::name() }}</strong></p>
@endsection
