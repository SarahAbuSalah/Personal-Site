<x-guest-layout>
    <div class="mb-6 text-center">
        <span
            class="inline-block px-4 py-1.5 !bg-slate-100 !text-brand !border !border-slate-200 !rounded-full font-semibold text-[0.8rem] tracking-wide mb-2">
        Welcome Back
        </span>
        <h2 class="text-3xl font-bold tracking-tight text-slate-800">{{ __('Sign in to your account') }}</h2>
        <p class="text-sm text-slate-500 mt-1">{{ __('Enter your credentials to access your dashboard') }}</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" class="text-slate-700 font-medium mb-1" />
            <input id="email"
                class="w-full rounded-2xl border border-slate-200 bg-slate-50/50 px-5 py-4 text-[0.95rem] text-slate-800 transition-all duration-300 placeholder:text-slate-400 focus:border-brand focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand/20 shadow-sm"
                type="email" name="email" :value="old('email')" required autofocus autocomplete="username"
                placeholder="Enter your email..." />
            <x-input-error :messages="$errors->get('email')" class="mt-1 px-2 text-sm text-red-600" />
        </div>

        <!-- Password -->
        <div>
            <x-input-label for="password" :value="__('Password')" class="text-slate-700 font-medium mb-1" />
            <input id="password"
                class="w-full rounded-2xl border border-slate-200 bg-slate-50/50 px-5 py-4 text-[0.95rem] text-slate-800 transition-all duration-300 placeholder:text-slate-400 focus:border-brand focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand/20 shadow-sm"
                type="password" name="password" required autocomplete="current-password"
                placeholder="Enter your password..." />
            <x-input-error :messages="$errors->get('password')" class="mt-1 px-2 text-sm text-red-600" />
        </div>

        <!-- Remember Me & Forgot Password -->
        <div class="flex items-center justify-between text-sm py-1">
            <label for="remember_me" class="inline-flex items-center cursor-pointer">
                <input id="remember_me" type="checkbox"
                    class="rounded border-slate-300 text-brand shadow-sm focus:ring-brand/20" name="remember">
                <span class="ms-2 text-slate-600">{{ __('Remember me') }}</span>
            </label>

            @if (Route::has('password.request'))
                <a class="font-semibold text-sm text-brand hover:underline rounded-md focus:outline-none"
                    href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif
        </div>

        <!-- Submit Button -->
        <div class="pt-2">
            <button
                class="flex w-full items-center justify-center gap-2 rounded-full bg-slate-800 px-6 py-4 font-semibold text-white shadow-md transition-all duration-300 hover:-translate-y-0.5 hover:bg-brand hover:shadow-brand-md"
                type="submit">
                <span>{{ __('Log in') }}</span>
                <i class="bi bi-box-arrow-in-right"></i>
            </button>
        </div>
    </form>
</x-guest-layout>
