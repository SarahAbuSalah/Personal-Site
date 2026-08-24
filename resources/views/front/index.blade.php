@extends('front.master')

@section('title', 'Home | ' . env('APP_NAME'))

@section('content')

    <!-- Hero Section -->
    <header class="custom-home-section py-5">
        <div class="container px-4 px-lg-5 py-4">
            <div class="row gx-5 align-items-center">
                <!-- Text Content -->
                <div class="col-lg-7 mb-5 mb-lg-0">
                    <div class="hero-content text-center text-lg-start">
                        <span class="custom-badge mb-4">
                            <i class="bi bi-stars me-1"></i> Full-Stack Development &middot; Web Architecture &middot; UI/UX
                            Design
                        </span>
                        <p class="text-uppercase tracking-wider fw-bold fs-6 mb-2" style="color: #627590;">I can help your
                            business to</p>
                        <h1 class="display-4 fw-bold text-slate-800 mb-4 lh-base" style="color: #1e293b;">
                            Build scalable web <span class="custom-gradient-text">applications</span>
                        </h1>
                        <p class="lead mb-5 fw-normal" style="color: #64748b; font-size: 1.05rem; line-height: 1.7;">
                            Transforming your vision into high-performing digital products using modern technologies like
                            Laravel, PHP, and responsive UI/UX design with 3+ years of practical experience
                        </p>
                        <div class="d-grid gap-3 d-sm-flex justify-content-sm-center justify-content-lg-start">
                            <a class="btn custom-btn-primary px-4 py-3 d-inline-flex align-items-center justify-content-center gap-2"
                                href="{{ route('front.resume') }}">
                                <i class="bi bi-file-earmark-person"></i> Resume
                            </a>
                            <a class="btn custom-btn-outline px-4 py-3 d-inline-flex align-items-center justify-content-center gap-2"
                                href="{{ route('front.projects') }}">
                                <i class="bi bi-collection"></i> Projects
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Profile Illustration / Image Box -->
                <div class="col-lg-5">
                    <div class="position-relative text-center">
                        <div class="custom-profile-card position-relative shadow-sm">
                            <div class="ratio ratio-1x1 rounded-xl overflow-hidden bg-slate-50">
                                @php
                                    $profileImage = \App\Models\Setting::where('key', 'profile_image')->value('value');
                                @endphp

                                <img src="{{ $profileImage ? asset('storage/' . $profileImage) : asset('assets/profile.png') }}"
                                    alt="Profile Image" class="img-fluid">
                            </div>
                            <div class="position-absolute bottom-0 start-50 translate-middle-x mb-n3 bg-white text-dark px-4 py-2 rounded-pill shadow-sm small fw-semibold d-inline-flex align-items-center gap-2"
                                style="border: 1px solid #e2e8f0;">
                                <span
                                    style="display:inline-block; width:8px; height:8px; background-color:#10b981; border-radius:50%;"></span>
                                Available for Hire
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- About Section -->
    <section class="custom-about-section py-5">
        <div class="container px-4 px-lg-5 py-4">
            <div class="row gx-5 justify-content-center">
                <div class="col-lg-8 text-center">
                    <span class="custom-badge mb-2">Introduction</span>
                    <h2 class="display-6 fw-bold mb-3" style="color: #1e293b;">About <span
                            class="custom-gradient-text">Me</span></h2>
                    <p class="lead fw-semibold mb-4" style="color: #334155;">Full-Stack Developer with 3+ years of practical
                        experience in building and testing great websites.</p>
                    <p class="mb-5 px-lg-4 lh-lg" style="color: #64748b; font-size: 0.95rem;">
                        Proficient in modern state management with a strong focus on intuitive, responsive UI/UX design and
                        performance optimization. Adept at troubleshooting complex issues, collaborating with
                        cross-functional teams, and leveraging technologies like Laravel, PHP, and JavaScript to deliver
                        high-quality, user-focused applications.
                    </p>

                    <!-- Social Media Links -->
                    <div class="social-links d-flex justify-content-center gap-3">
                        @if (!empty($settings['twitter']))
                            <a class="social-icon-box" target="_blank" href="{{ $settings['twitter'] }}"
                                aria-label="Twitter">
                                <i class="bi bi-twitter"></i>
                            </a>
                        @endif
                        @if (!empty($settings['facebook']))
                            <a class="social-icon-box" target="_blank" href="{{ $settings['facebook'] }}"
                                aria-label="Facebook">
                                <i class="bi bi-facebook"></i>
                            </a>
                        @endif
                        @if (!empty($settings['linkedin']))
                            <a class="social-icon-box" target="_blank" href="{{ $settings['linkedin'] }}"
                                aria-label="LinkedIn">
                                <i class="bi bi-linkedin"></i>
                            </a>
                        @endif
                        @if (!empty($settings['github']))
                            <a class="social-icon-box" target="_blank" href="{{ $settings['github'] }}" aria-label="GitHub">
                                <i class="bi bi-github"></i>
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
