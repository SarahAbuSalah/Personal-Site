@extends('front.master')

@section('title', 'Resume | ' . env('APP_NAME'))

@section('content')
    <!-- Page Content-->
    <div class="custom-resume-section py-5">
        <div class="container py-4">
            <div class="text-center mb-5">
                <span class="custom-badge mb-2"><i class="bi bi-stars me-1"></i>My Background</span>
                <h1 class="display-5 fw-bold text-dark tracking-tight">Professional <span
                        class="custom-gradient-text">Resume</span></h1>
                <p class="text-muted mt-2" style="color: #64748b !important;">Professional experience, training, education,
                    skills, and languages</p>
            </div>

            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <!-- Experience & Training Section-->
                    <section class="mb-5">
                        <div class="d-flex align-items-center justify-content-between mb-4">
                            <h2 class="h3 fw-bold text-dark mb-0" style="color: #1e293b;">Experience & Professional Training
                            </h2>
                            <!-- Download resume button-->
                            <a class="btn custom-btn-primary btn-primary-custom px-4 py-2 rounded-pill shadow-sm fw-semibold d-inline-flex align-items-center gap-2"
                                onclick="window.print()">
                                <i class="bi bi-download"></i> Download Resume
                            </a>
                        </div>

                        @foreach ($experiences as $exp)
                            <!-- Experience Card -->
                            <div class="custom-resume-card mb-4">
                                <div class="card-body p-4 p-md-5">
                                    <div class="row align-items-center gx-5">
                                        <div class="col-lg-4 text-center text-lg-start mb-4 mb-lg-0">
                                            <div class="p-3 rounded-4"
                                                style="background-color: #f8fafc; border: 1px solid #f1f5f9;">
                                                <div class="fw-bold small mb-2 custom-gradient-text">{{ $exp->start_date }}
                                                    - {{ $exp->end_date }}</div>
                                                <div class="fw-bold text-dark h5 mb-1" style="color: #1e293b;">
                                                    {{ $exp->title }}</div>
                                                <div class="small fw-semibold" style="color: #334155;">{{ $exp->company }}
                                                </div>
                                                <div class="small text-muted" style="color: #64748b !important;">
                                                    {{ $exp->location }}</div>
                                            </div>
                                        </div>
                                        <div class="col-lg-8">
                                            <div class="lh-base" style="color: #64748b; font-size: 0.95rem;">
                                                {{ $exp->description }}</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </section>

                    <!-- Education Section-->
                    <section class="mb-5">
                        <h2 class="h3 fw-bold text-dark mb-4" style="color: #1e293b;">Education</h2>

                        @foreach ($educations as $edu)
                            <!-- Education Card -->
                            <div class="custom-resume-card mb-4">
                                <div class="card-body p-4 p-md-5">
                                    <div class="row align-items-center gx-5">
                                        <div class="col-lg-4 text-center text-lg-start mb-4 mb-lg-0">
                                            <div class="p-3 rounded-4"
                                                style="background-color: #f8fafc; border: 1px solid #f1f5f9;">
                                                <div class="fw-bold small mb-2 custom-gradient-text">
                                                    {{ \Carbon\Carbon::parse($edu->start_date)->format('Y') }}
                                                    - {{ \Carbon\Carbon::parse($edu->end_date)->format('Y') }}</div>
                                                <div class="fw-bold text-dark h5 mb-1" style="color: #1e293b;">
                                                    {{ $edu->collage }}</div>
                                                <div class="small mb-2 fw-semibold" style="color: #334155;">
                                                    {{ $edu->location }}</div>
                                                <div class="small fst-italic text-muted" style="color: #64748b !important;">
                                                    {{ $edu->degree }}</div>
                                            </div>
                                        </div>
                                        <div class="col-lg-8">
                                            <div class="lh-base" style="color: #64748b; font-size: 0.95rem;">
                                                {{ $edu->description }}</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </section>

                    <!-- Skills & Languages Section-->
                    <section>
                        <div class="custom-resume-card">
                            <div class="card-body p-4 p-md-5">
                                <!-- Professional skills list-->
                                <div class="d-flex align-items-center mb-4">
                                    <div class="rounded-3 me-3 d-flex align-items-center justify-content-center text-white shadow-sm"
                                        style="width: 45px; height: 45px; background: #334155;"><i
                                            class="bi bi-tools fs-5"></i></div>
                                    <h3 class="h4 fw-bold text-dark mb-0" style="color: #1e293b;">Professional Skills</h3>
                                </div>
                                <div class="row row-cols-1 row-cols-md-3 g-3 mb-5">
                                    @foreach ($skills as $skill)
                                        <div class="col">
                                            <div class="d-flex align-items-center rounded-3 p-3 h-100 fw-medium"
                                                style="background-color: #f8fafc; border: 1px solid #e2e8f0; color: #334155;">
                                                <i class="bi bi-check2-circle me-2 fs-5" style="color: #8c4161;"></i>
                                                {{ $skill->title }}
                                            </div>
                                        </div>
                                    @endforeach
                                </div>

                                <!-- Languages list-->
                                <div class="mb-0">
                                    <div class="d-flex align-items-center mb-4">
                                        <div class="rounded-3 me-3 d-flex align-items-center justify-content-center text-white shadow-sm"
                                            style="width: 45px; height: 45px; background: #334155;"><i
                                                class="bi bi-translate fs-5"></i></div>
                                        <h3 class="h4 fw-bold text-dark mb-0" style="color: #1e293b;">Languages</h3>
                                    </div>
                                    <div class="row row-cols-1 row-cols-md-3 g-3">
                                        @foreach ($languages as $lang)
                                            <div class="col">
                                                <div class="d-flex align-items-center rounded-3 p-3 h-100 fw-medium"
                                                    style="background-color: #f8fafc; border: 1px solid #e2e8f0; color: #334155;">
                                                    <i class="bi bi-check2-circle me-2 fs-5" style="color: #8c4161;"></i>
                                                    {{ $lang->title }}
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>
            </div>
        </div>
    </div>
@endsection
