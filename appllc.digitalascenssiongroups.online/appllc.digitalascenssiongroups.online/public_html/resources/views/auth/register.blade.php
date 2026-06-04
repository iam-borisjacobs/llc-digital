<x-guest-layout>
    <div class="text-center mb-6">
        <h2 class="text-2xl font-bold dag-text-dark tracking-tight">Create an Account</h2>
        <p class="text-[13px] dag-text-muted mt-3 font-medium leading-relaxed max-w-[280px] mx-auto">
            Sign up for {{ \App\Helpers\Branding::abbr() }} Family Office to access {{ \App\Helpers\Branding::name() }} LLC Services.
        </p>
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div class="mb-4">
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" placeholder="Full Name*"
                   class="block dag-guest-input">
            <x-input-error :messages="$errors->get('name')" class="mt-2 text-red-600" />
        </div>

        <!-- Email Address -->
        <div class="mb-4">
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" placeholder="Email address*"
                   class="block dag-guest-input">
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-600" />
        </div>

        <!-- Password -->
        <div class="mb-4 relative" x-data="{ show: false }">
            <input id="password" :type="show ? 'text' : 'password'" name="password" required autocomplete="new-password" placeholder="Password*"
                   class="block dag-guest-input pr-10">
            <button type="button" @click="show = !show" class="absolute inset-y-0 right-0 pr-3 flex items-center cursor-pointer focus:outline-none">
                <svg x-show="!show" class="h-4 w-4" style="color: #9ca3af;" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                </svg>
                <svg x-show="show" style="display: none;" class="h-4 w-4" style="color: #9ca3af;" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                </svg>
            </button>
            <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-600" />
        </div>

        <!-- Confirm Password -->
        <div class="mb-6 relative" x-data="{ show: false }">
            <input id="password_confirmation" :type="show ? 'text' : 'password'" name="password_confirmation" required autocomplete="new-password" placeholder="Confirm Password*"
                   class="block dag-guest-input pr-10">
            <button type="button" @click="show = !show" class="absolute inset-y-0 right-0 pr-3 flex items-center cursor-pointer focus:outline-none">
                <svg x-show="!show" class="h-4 w-4" style="color: #9ca3af;" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                </svg>
                <svg x-show="show" style="display: none;" class="h-4 w-4" style="color: #9ca3af;" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                </svg>
            </button>
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-red-600" />
        </div>

        <!-- Submit Button -->
        <div class="mt-4 mb-5">
            <button type="submit" class="flex justify-center shadow-sm dag-btn-primary">
                Sign up
            </button>
        </div>

        <!-- Log In Link -->
        <div class="text-[13px] dag-text-muted">
            Already have an account? 
            <a href="{{ route('login') }}" class="dag-link transition-colors">
                Log in
            </a>
        </div>
        
        <!-- Divider -->
        <div class="relative mt-6 mb-6">
            <div class="absolute inset-0 flex items-center">
                <div class="w-full dag-divider-line"></div>
            </div>
            <div class="relative flex justify-center text-[11px] uppercase">
                <span class="px-3 font-medium dag-divider-text">OR</span>
            </div>
        </div>

        <!-- Social Buttons -->
        <div class="space-y-3">
            <button type="button" class="w-full flex items-center py-2.5 px-3 rounded-sm shadow-sm transition-colors dag-social-btn">
                <svg class="w-5 h-5 ml-1" viewBox="0 0 24 24">
                    <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
                    <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                    <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/>
                    <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
                </svg>
                <span class="flex-1 text-center text-[13px] font-medium -ml-4" style="color: #374151;">Sign up with Google</span>
            </button>

            <button type="button" class="w-full flex items-center py-2.5 px-3 rounded-sm shadow-sm transition-colors dag-social-btn">
                <svg class="w-5 h-5 ml-1" viewBox="0 0 21 21">
                    <rect x="1" y="1" width="9" height="9" fill="#f25022"/>
                    <rect x="11" y="1" width="9" height="9" fill="#7fba00"/>
                    <rect x="1" y="11" width="9" height="9" fill="#00a4ef"/>
                    <rect x="11" y="11" width="9" height="9" fill="#ffb900"/>
                </svg>
                <span class="flex-1 text-center text-[13px] font-medium -ml-4" style="color: #374151;">Sign up with Microsoft Account</span>
            </button>

            <button type="button" class="w-full flex items-center py-2.5 px-3 rounded-sm shadow-sm transition-colors dag-social-btn">
                <img src="{{ \App\Helpers\Branding::logo() }}" alt="DFO" class="w-5 h-5 ml-1" style="filter: grayscale(1) brightness(0);">
                <span class="flex-1 text-center text-[13px] font-medium -ml-4" style="color: #374151;">Sign up with DFO</span>
            </button>
        </div>
    </form>
</x-guest-layout>
