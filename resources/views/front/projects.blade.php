@extends('front.master')

@section('title', 'Projects | ' . env('APP_NAME'))

@section('content')

    <!-- Projects Section -->
    <section class="custom-projects-section py-5">
        <div class="container py-4">
            <div class="text-center mb-5">
                <span class="custom-badge mb-2"><i class="bi bi-stars me-1"></i>My Portfolio</span>
                <h1 class="display-5 fw-bold text-dark tracking-tight">Featured <span
                        class="custom-gradient-text">Projects</span></h1>
                <p class="text-muted mt-2" style="color: #64748b !important;">A selection of things I've built with passion
                    and code.</p>
            </div>

            <div class="row justify-content-center">
                <div class="col-lg-10">

                    <!-- Search & Filter Form -->
                    <form action="{{ route('front.projects') }}" method="GET" class="mb-4">
                        <div class="row g-2">
                            <div class="col-md-8">
                                <div
                                    class="input-group search-box-wrapper shadow-sm bg-white border border-slate-200 h-100">
                                    <span class="input-group-text bg-transparent border-0 ps-3 text-muted">
                                        <i class="bi bi-search"></i>
                                    </span>
                                    <input type="text" name="search"
                                        class="form-control border-0 shadow-none bg-transparent py-3"
                                        placeholder="Search for a project..." value="{{ request('search') }}">
                                    @if (request('search') || request('sort'))
                                        <input type="hidden" name="sort" value="{{ request('sort') }}">
                                    @endif
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="d-flex gap-2 h-100">
                                    <select name="sort"
                                        class="form-select border border-slate-200 shadow-sm bg-white rounded-4 py-3 px-3 custom-select-filter"
                                        onchange="this.form.submit()">
                                        <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Latest
                                            Added</option>
                                        <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Oldest
                                            Added</option>
                                        <option value="name_asc" {{ request('sort') == 'name_asc' ? 'selected' : '' }}>
                                            Name (A-Z)</option>
                                        <option value="name_desc" {{ request('sort') == 'name_desc' ? 'selected' : '' }}>
                                            Name (Z-A)</option>
                                    </select>

                                    @if (request('search') || (request('sort') && request('sort') != 'latest'))
                                        <a href="{{ route('front.projects') }}"
                                            class="btn btn-light border border-slate-200 shadow-sm rounded-4 d-flex align-items-center justify-content-center px-3"
                                            title="Reset">
                                            <i class="bi bi-arrow-counterclockwise text-muted"></i>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </form>

                    @forelse ($projects as $project)
                        <!-- Custom Project Card -->
                        <a href="{{ route('projects.show', $project->id) }}" class="custom-card mb-4 text-decoration-none">
                            <div class="custom-card-inner">
                                <div class="custom-content-side">
                                    <div class="d-flex align-items-center gap-2 mb-2">
                                        <span class="dot-indicator" style="background-color: #8c4161;"></span>
                                        <span class="text-uppercase small fw-bold tracking-wide"
                                            style="font-size: 0.75rem; color: #64748b;">Web Application</span>
                                    </div>
                                    <h2 class="project-title">{{ $project->title }}</h2>
                                    <p class="project-desc">{{ $project->description }}</p>

                                    <div class="project-link-btn" style="color: #8c4161;">
                                        <span>Explore Project</span>
                                        <i class="bi bi-arrow-up-right"></i>
                                    </div>
                                </div>
                                <div class="custom-image-side">
                                    @if (!empty($project->image))
                                        <img src="{{ asset($project->image) }}" alt="{{ $project->title }}" />
                                    @else
                                        <div
                                            class="d-flex align-items-center justify-content-center w-100 h-100 bg-slate-100 text-slate-400">
                                            No Image
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </a>
                    @empty
                        <div class="text-center py-5 bg-white rounded-4 border border-slate-200 shadow-sm">
                            <i class="bi bi-folder-x fs-1 text-muted mb-3 d-block" style="color: #8c4161 !important;"></i>
                            <h4 class="text-dark fw-bold mb-2">لا توجد مشاريع مطابقة</h4>
                            <p class="text-muted small mb-4">لم نتمكن من العثور على أي نتائج تتطابق مع بحثك أو الفلتر
                                المختار.</p>
                            <a href="{{ route('front.projects') }}"
                                class="btn btn-outline-secondary rounded-pill px-4 py-2">عرض كل المشاريع</a>
                        </div>
                    @endforelse

                    @if ($projects->hasPages() || $projects->total() > 0)
                        <div class="d-flex justify-content-center mt-5 custom-pagination">
                            {{ $projects->appends(request()->all())->links('pagination::bootstrap-5') }}
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action Section -->
    <section class="custom-cta-section py-5">
        <div class="container text-center py-5">
            <h2 class="display-5 fw-bold text-white mb-3">Let's build something extraordinary together</h2>
            <p class="text-white-50 mb-4 mx-auto" style="max-width: 600px;">Have a project in mind or want to collaborate?
                Reach out and let's turn your ideas into reality.</p>
            <a class="custom-btn-shine" href="{{ route('front.contact') }}">
                <span>Get in Touch</span>
                <i class="bi bi-arrow-right"></i>
            </a>
        </div>
    </section>

@endsection
