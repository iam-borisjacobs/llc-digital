<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="robots" content="noindex, nofollow">
        
        <link rel="icon" href="{{ \App\Helpers\Branding::favicon() }}">

        <title>{{ \App\Helpers\Branding::name() }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <style>
            /* Force light mode and override global dark mode from app.css */
            body {
                background-color: #f4f5f7 !important;
                font-family: 'Inter', sans-serif !important;
                color: #111827 !important;
            }
            .dag-guest-card {
                background-color: #ffffff !important;
                box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06) !important;
                border-color: #e5e7eb !important;
                color: #111827 !important;
            }
            .dag-guest-input {
                background-color: #ffffff !important;
                border: 1px solid #d1d5db !important;
                color: #111827 !important;
                width: 100%;
                border-radius: 0.125rem;
                padding: 0.625rem 0.75rem;
                font-size: 0.875rem;
            }
            .dag-guest-input::placeholder {
                color: #6b7280 !important;
            }
            .dag-guest-input:focus {
                border-color: #0073B1 !important;
                box-shadow: 0 0 0 1px #0073B1 !important;
                outline: none !important;
            }
            .dag-btn-primary {
                background-color: #0073B1 !important;
                color: #ffffff !important;
                border: none !important;
                width: 100%;
                border-radius: 0.125rem;
                padding: 0.625rem 1rem;
                font-size: 0.875rem;
                font-weight: 500;
                cursor: pointer;
                transition: background-color 0.2s;
            }
            .dag-btn-primary:hover {
                background-color: #005f92 !important;
            }
            .dag-link {
                color: #0073B1 !important;
                font-weight: 700;
                text-decoration: none;
            }
            .dag-link:hover {
                color: #005f92 !important;
                text-decoration: underline;
            }
            .dag-text-muted {
                color: #4b5563 !important;
            }
            .dag-text-dark {
                color: #111827 !important;
            }
            .dag-social-btn {
                background-color: #ffffff !important;
                border: 1px solid #d1d5db !important;
                color: #374151 !important;
            }
            .dag-social-btn:hover {
                background-color: #f9fafb !important;
            }
            .dag-divider-line {
                border-top: 1px solid #e5e7eb !important;
            }
            .dag-divider-text {
                background-color: #ffffff !important;
                color: #6b7280 !important;
            }
        </style>
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0">
            <div class="w-full sm:max-w-md mt-6 px-8 py-10 dag-guest-card overflow-hidden rounded-md border">
                <div class="flex justify-center mb-6">
                    <a href="/">
                        <img src="{{ \App\Helpers\Branding::logo() }}" alt="{{ \App\Helpers\Branding::name() }}" class="w-14 h-14">
                    </a>
                </div>
                
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
