<x-guest-layout>
    <div class="text-center mb-8">
        <h2 class="text-2xl font-serif text-white font-bold tracking-tight">Verify Your Email</h2>
        <p class="text-sm text-gray-400 mt-4 leading-relaxed font-medium">
            Please verify your email address before continuing. We just emailed a verification link to you. If you didn't receive it, we will gladly send you another.
        </p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-6 font-medium text-sm text-green-400 text-center bg-green-900/30 border border-green-800/50 rounded-lg p-3">
            {{ __('A new verification link has been sent to the email address you provided during registration.') }}
        </div>
    @endif

    <div class="mt-6 flex flex-col sm:flex-row items-center justify-between gap-4">
        <form method="POST" action="{{ route('verification.send') }}" class="w-full sm:w-auto">
            @csrf

            <button type="submit" class="w-full sm:w-auto flex justify-center py-3 px-6 border border-transparent rounded-lg shadow-sm text-sm font-bold text-white bg-[#0066cc] hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#0066cc] focus:ring-offset-slate-900 uppercase tracking-wider transition-colors">
                Resend Verification Email
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}" class="w-full sm:w-auto">
            @csrf

            <button type="submit" class="w-full sm:w-auto text-sm font-semibold text-gray-400 hover:text-white transition-colors underline underline-offset-4">
                Log Out
            </button>
        </form>
    </div>
</x-guest-layout>
