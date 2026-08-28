@extends('front.master')

@section('title', 'Home | ' . env('APP_NAME'))

@section('content')

    <!-- Hero Section -->
    <header class="bg-slate-50 min-h-[85vh] flex items-center py-12">
    <div class="mx-auto w-full max-w-7xl px-8 md:px-20 py-4">
        <div class="grid items-center gap-12 lg:grid-cols-12">
            <!-- Text Content -->
            <div class="mb-5 lg:col-span-7 lg:mb-0">
                <div class="hero-content text-center lg:text-left">
                    <span class="inline-block px-4 py-1.5 bg-slate-100 text-brand border border-slate-200 rounded-full font-semibold text-[0.8rem] tracking-wide mb-4">
                        <i class="bi bi-stars me-1"></i> Full-Stack Development &middot; Web Architecture &middot; UI/UX Design
                    </span>
                    <p class="mb-2 text-sm font-bold uppercase tracking-wider text-[#627590]">I can help your business to</p>
                    <h1 class="mb-4 text-5xl font-bold leading-tight text-slate-800">
                        Build scalable web <span class="bg-gradient-to-br from-slate-800 to-slate-500 bg-clip-text text-transparent">applications</span>
                    </h1>
                    <p class="mb-5 text-[1.05rem] font-normal leading-[1.7] text-slate-500">
                        Transforming your vision into high-performing digital products using modern technologies like Laravel, PHP, and responsive UI/UX design with 3+ years of practical experience
                    </p>
                    <div class="flex flex-col justify-center gap-3 sm:flex-row lg:justify-start">
                        <a class="inline-flex items-center justify-center gap-2 rounded-xl bg-slate-700 px-4 py-3 font-semibold text-white shadow-sm transition-all duration-300 hover:-translate-y-px hover:bg-slate-900"
                            href="{{ route('front.resume') }}">
                            <i class="bi bi-file-earmark-person"></i> Resume
                        </a>
                        <a class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-300 bg-white px-4 py-3 font-semibold text-slate-700 shadow-[0_1px_2px_0_rgba(0,0,0,0.02)] transition-all duration-300 hover:-translate-y-px hover:border-slate-400 hover:bg-slate-100 hover:text-slate-900"
                            href="{{ route('front.projects') }}">
                            <i class="bi bi-collection"></i> Projects
                        </a>
                    </div>
                </div>
            </div>

            <!-- Profile Illustration / Image Box -->
            <div class="text-center lg:col-span-5 flex justify-center">
                <div class="relative w-full max-w-md">
                    <div class="relative bg-white rounded-2xl border border-slate-200 shadow-[0_1px_3px_0_rgba(0,0,0,0.05)] p-4 transition-transform duration-[400ms] hover:-translate-y-[5px] hover:shadow-[0_10px_15px_-3px_rgba(0,0,0,0.05)]">
                        <div class="aspect-square overflow-hidden rounded-xl bg-slate-50">
                            @php
                                $profileImage = \App\Models\Setting::where('key', 'profile_image')->value('value');
                            @endphp

                            <img src="{{ $profileImage ? asset('storage/' . $profileImage) : asset('assets/profile.png') }}"
                                alt="Profile Image" class="h-full w-full object-cover">
                        </div>
                        <div class="absolute bottom-0 left-1/2 mb-[-0.75rem] inline-flex -translate-x-1/2 items-center gap-2 whitespace-nowrap rounded-full border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-900 shadow-sm">
                            <span class="inline-block w-2 h-2 bg-emerald-500 rounded-full"></span>
                            Available for Hire
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>

    <!-- About Section -->
    <section class="bg-white border-t border-slate-200 py-5">
        <div class="mx-auto w-full max-w-7xl px-4 py-4 lg:px-5">
            <div class="flex justify-center">
                <div class="w-full text-center lg:max-w-3xl">
                    <span
                        class="inline-block px-4 py-1.5 bg-slate-100 text-brand border border-slate-200 rounded-full font-semibold text-[0.8rem] tracking-wide mb-2"><i class="bi bi-stars me-1"></i>Introduction</span>
                    <h2 class="mb-3 text-4xl font-bold text-slate-800">About <span
                            class="bg-gradient-to-br from-slate-800 to-slate-500 bg-clip-text text-transparent">Me</span>
                    </h2>
                    <p class="mb-4 text-xl font-semibold text-slate-700">Full-Stack Developer with 3+ years of practical
                        experience in building and testing great websites.</p>
                    <p class="mb-5 px-4 text-[0.95rem] leading-loose text-slate-500">
                        Proficient in modern state management with a strong focus on intuitive, responsive UI/UX design and
                        performance optimization. Adept at troubleshooting complex issues, collaborating with
                        cross-functional teams, and leveraging technologies like Laravel, PHP, and JavaScript to deliver
                        high-quality, user-focused applications.
                    </p>

                    <!-- Social Media Links -->
                    <div class="social-links flex justify-center gap-3">
                        @if (!empty($settings['twitter']))
                            <a class="w-12 h-12 bg-slate-50 border border-slate-200 rounded-full inline-flex items-center justify-center text-slate-500 text-[1.15rem] transition-all duration-300 no-underline hover:bg-slate-700 hover:text-white hover:border-slate-700 hover:-translate-y-0.5 hover:shadow-[0_4px_6px_-1px_rgba(0,0,0,0.1)]"
                                target="_blank" href="{{ $settings['twitter'] }}" aria-label="Twitter">
                                <i class="bi bi-twitter"></i>
                            </a>
                        @endif
                        @if (!empty($settings['facebook']))
                            <a class="w-12 h-12 bg-slate-50 border border-slate-200 rounded-full inline-flex items-center justify-center text-slate-500 text-[1.15rem] transition-all duration-300 no-underline hover:bg-slate-700 hover:text-white hover:border-slate-700 hover:-translate-y-0.5 hover:shadow-[0_4px_6px_-1px_rgba(0,0,0,0.1)]"
                                target="_blank" href="{{ $settings['facebook'] }}" aria-label="Facebook">
                                <i class="bi bi-facebook"></i>
                            </a>
                        @endif
                        @if (!empty($settings['linkedin']))
                            <a class="w-12 h-12 bg-slate-50 border border-slate-200 rounded-full inline-flex items-center justify-center text-slate-500 text-[1.15rem] transition-all duration-300 no-underline hover:bg-slate-700 hover:text-white hover:border-slate-700 hover:-translate-y-0.5 hover:shadow-[0_4px_6px_-1px_rgba(0,0,0,0.1)]"
                                target="_blank" href="{{ $settings['linkedin'] }}" aria-label="LinkedIn">
                                <i class="bi bi-linkedin"></i>
                            </a>
                        @endif
                        @if (!empty($settings['github']))
                            <a class="w-12 h-12 bg-slate-50 border border-slate-200 rounded-full inline-flex items-center justify-center text-slate-500 text-[1.15rem] transition-all duration-300 no-underline hover:bg-slate-700 hover:text-white hover:border-slate-700 hover:-translate-y-0.5 hover:shadow-[0_4px_6px_-1px_rgba(0,0,0,0.1)]"
                                target="_blank" href="{{ $settings['github'] }}" aria-label="GitHub">
                                <i class="bi bi-github"></i>
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
