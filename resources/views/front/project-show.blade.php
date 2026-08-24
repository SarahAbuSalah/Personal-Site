@extends('front.master')

@section('title', $project->title . ' | ' . env('APP_NAME'))

@section('content')

    <header class="custom-project-section py-5">
        <div class="container px-4 px-lg-5 py-4">

            <!-- Back Button -->
            <div class="row justify-content-center mb-4">
                <div class="col-lg-10">
                    <a href="{{ route('front.projects') }}" class="btn custom-btn-outline px-3 py-2 d-inline-flex align-items-center gap-2" style="font-size: 0.9rem;">
                        <i class="bi bi-arrow-left"></i> Back to Projects
                    </a>
                </div>
            </div>

            <!-- Project Details Card -->
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="custom-project-card p-4 p-md-5">
                        <div class="row gx-5 align-items-center">

                            <!-- Content Side -->
                            <div class="col-lg-6 mb-4 mb-lg-0">
                                <span class="custom-badge mb-3">
                                    <i class="bi bi-folder2-open me-1"></i> Web Application
                                </span>
                                <h1 class="fw-bold text-slate-800 mb-3 lh-base" style="color: #1e293b; font-size: 2.25rem;">
                                    {{ $project->title }}
                                </h1>
                                <p class="mb-4 lh-lg" style="color: #64748b; font-size: 1.05rem;">
                                    {{ $project->description }}
                                </p>

                                @if(!empty($project->link))
                                    <div class="d-flex gap-3">
                                        <a href="{{ $project->link }}" target="_blank" class="btn custom-btn-primary px-4 py-3 d-inline-flex align-items-center gap-2">
                                            <span>Live Preview</span>
                                            <i class="bi bi-arrow-up-right"></i>
                                        </a>
                                    </div>
                                @endif
                            </div>

                            <!-- Image Side -->
                            <div class="col-lg-6">
                                <div class="ratio ratio-4x3 rounded-4 overflow-hidden bg-slate-50 border border-slate-100 shadow-sm">
                                    @if(!empty($project->image))
                                        <img class="object-fit-cover w-100 h-100" src="{{ asset($project->image) }}" alt="{{ $project->title }}" />
                                    @else
                                        <div class="d-flex align-items-center justify-content-center text-muted">
                                            <i class="bi bi-image fs-1"></i>
                                        </div>
                                    @endif
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

        </div>
    </header>

@endsection
