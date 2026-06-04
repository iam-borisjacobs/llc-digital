<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>{{ $subject ?? '{{ \App\Helpers\Branding::abbr() }} for Business' }}</title>
    <style>
        /* Reset */
        body, table, td, a { -webkit-text-size-adjust: 100%; -ms-text-size-adjust: 100%; }
        table, td { mso-table-lspace: 0pt; mso-table-rspace: 0pt; }
        img { -ms-interpolation-mode: bicubic; border: 0; height: auto; line-height: 100%; outline: none; text-decoration: none; }

        /* Base */
        body {
            margin: 0 !important;
            padding: 0 !important;
            background-color: #f1f5f9;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, sans-serif;
        }

        /* Wrapper */
        .email-wrapper {
            width: 100%;
            background-color: #f1f5f9;
            padding: 40px 0;
        }

        /* Container */
        .email-container {
            max-width: 580px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 24px rgba(0,0,0,0.08);
        }

        /* Header */
        .email-header {
            background-color: #0d1117;
            padding: 28px 40px;
            text-align: center;
            border-bottom: 3px solid #0088cc;
        }

        .email-header .logo-text {
            color: #ffffff;
            font-size: 20px;
            font-weight: 700;
            letter-spacing: 0.5px;
            text-decoration: none;
        }

        .email-header .logo-dot {
            color: #0088cc;
        }

        /* Body */
        .email-body {
            padding: 40px 40px 32px;
            color: #1e293b;
        }

        .email-body h1 {
            font-size: 22px;
            font-weight: 700;
            color: #0f172a;
            margin: 0 0 16px 0;
            line-height: 1.3;
        }

        .email-body p {
            font-size: 15px;
            line-height: 1.7;
            color: #475569;
            margin: 0 0 16px 0;
        }

        /* Info Table */
        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin: 24px 0;
            border-radius: 8px;
            overflow: hidden;
        }

        .info-table th {
            background-color: #f8fafc;
            text-align: left;
            padding: 10px 14px;
            font-size: 12px;
            font-weight: 600;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 1px solid #e2e8f0;
        }

        .info-table td {
            padding: 11px 14px;
            font-size: 14px;
            color: #334155;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: top;
        }

        .info-table tr:last-child td {
            border-bottom: none;
        }

        .info-table td.label {
            font-weight: 600;
            color: #64748b;
            width: 38%;
        }

        /* Status Badge */
        .badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        .badge-pending  { background: #fef3c7; color: #92400e; }
        .badge-approved { background: #dcfce7; color: #166534; }
        .badge-rejected { background: #fee2e2; color: #991b1b; }

        /* CTA Button */
        .btn-wrapper {
            text-align: center;
            margin: 28px 0 8px;
        }

        .btn-primary {
            display: inline-block;
            background-color: #0088cc;
            color: #ffffff !important;
            text-decoration: none;
            padding: 14px 32px;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 600;
            letter-spacing: 0.2px;
        }

        .btn-danger {
            display: inline-block;
            background-color: #dc2626;
            color: #ffffff !important;
            text-decoration: none;
            padding: 14px 32px;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 600;
        }

        /* Alert Box */
        .alert {
            border-radius: 8px;
            padding: 14px 18px;
            margin: 20px 0;
            font-size: 14px;
            line-height: 1.6;
        }
        .alert-success { background: #f0fdf4; border-left: 4px solid #22c55e; color: #166534; }
        .alert-warning { background: #fffbeb; border-left: 4px solid #f59e0b; color: #92400e; }
        .alert-danger   { background: #fef2f2; border-left: 4px solid #ef4444; color: #991b1b; }
        .alert-info     { background: #eff6ff; border-left: 4px solid #3b82f6; color: #1e40af; }

        /* Divider */
        .divider {
            border: none;
            border-top: 1px solid #e2e8f0;
            margin: 24px 0;
        }

        /* Footer */
        .email-footer {
            background-color: #f8fafc;
            border-top: 1px solid #e2e8f0;
            padding: 24px 40px;
            text-align: center;
        }

        .email-footer p {
            font-size: 12px;
            color: #94a3b8;
            margin: 0 0 6px 0;
            line-height: 1.6;
        }

        .email-footer a {
            color: #0088cc;
            text-decoration: none;
        }

        @media only screen and (max-width: 600px) {
            .email-body { padding: 24px 20px; }
            .email-header { padding: 20px; }
            .email-footer { padding: 20px; }
        }
    </style>
</head>
<body>
<div class="email-wrapper">
    <div class="email-container">

        {{-- HEADER --}}
        <div class="email-header">
            <span class="logo-text">DAG <span class="logo-dot">•</span> for Business</span>
        </div>

        {{-- BODY --}}
        <div class="email-body">
            @yield('content')
        </div>

        {{-- FOOTER --}}
        <div class="email-footer">
            <p>© {{ date('Y') }} {{ \App\Helpers\Branding::name() }}. All rights reserved.</p>
            <p>
                <a href="{{ url('/dashboard') }}">Dashboard</a> &nbsp;·&nbsp;
                <a href="{{ url('/') }}">Website</a>
            </p>
            <p style="margin-top:10px; font-size:11px; color:#cbd5e1;">
                You received this email because you have an account with {{ \App\Helpers\Branding::abbr() }} for Business.<br>
                If you did not request this, please ignore or contact support.
            </p>
        </div>

    </div>
</div>
</body>
</html>
