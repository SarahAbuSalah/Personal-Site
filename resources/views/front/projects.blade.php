@extends('front.master')

@section('title', 'Projects | ' . env('APP_NAME'))

@section('content')

    <!-- Projects Section -->
    <section class="!bg-slate-50 min-h-[80vh] py-5">
        <div class="mx-auto w-full max-w-7xl py-4 px-4">
            <div class="text-center mb-5">
                <span class="inline-block px-4 py-1.5 !bg-slate-100 !text-brand !border !border-slate-200 !rounded-full font-semibold text-[0.8rem] tracking-wide mb-2">
                    <i class="bi bi-stars me-1"></i>My Portfolio</span>
                <h1 class="text-4xl font-bold tracking-tight !text-slate-800">Featured <span
                        class="!bg-gradient-to-br !from-brand !to-brand-light !bg-clip-text !text-transparent">Projects</span></h1>
                <p class="mt-2 !text-slate-500">A selection of things I've built with passion
                    and code.</p>
            </div>

            <!-- Main Centered Container (Ensures search bar & cards share the exact same width) -->
            <div class="flex justify-center">
                <div class="w-full lg:max-w-5xl">

                    <!-- Search & Filter Form -->
                    <form action="{{ route('front.projects') }}" method="GET" class="mb-6">
                        <div class="grid gap-3 md:grid-cols-12">
                            <div class="md:col-span-8">
                                <div
                                    class="flex h-full items-center rounded-2xl border border-slate-200 bg-white shadow-sm px-3">
                                    <span class="bg-transparent text-slate-400 me-2">
                                        <i class="bi bi-search"></i>
                                    </span>
                                    <input type="text" name="search"
                                        class="w-full border-0 bg-transparent py-3 text-slate-800 text-sm outline-none placeholder:text-slate-400"
                                        placeholder="Search for a project..." value="{{ request('search') }}">
                                    @if (request('search') || request('sort'))
                                        <input type="hidden" name="sort" value="{{ request('sort') }}">
                                    @endif
                                </div>
                            </div>

                            <div class="md:col-span-4">
                                <div class="flex h-full gap-2">
                                    <select name="sort"
                                        class="w-full bg-white border border-slate-200 text-slate-800 text-sm rounded-2xl focus:ring-2 focus:ring-brand focus:border-brand block p-3 shadow-sm outline-none transition-all font-medium"
                                        onchange="this.form.submit()">
                                        <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Latest Added</option>
                                        <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Oldest Added</option>
                                        <option value="name_asc" {{ request('sort') == 'name_asc' ? 'selected' : '' }}>Name (A-Z)</option>
                                        <option value="name_desc" {{ request('sort') == 'name_desc' ? 'selected' : '' }}>Name (Z-A)</option>
                                    </select>

                                    @if (request('search') || (request('sort') && request('sort') != 'latest'))
                                        <a href="{{ route('front.projects') }}"
                                            class="flex items-center justify-center rounded-2xl border border-slate-200 bg-white px-4 shadow-sm hover:bg-slate-50 transition-all"
                                            title="Reset">
                                            <i class="bi bi-arrow-counterclockwise !text-slate-500"></i>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </form>

                    <!-- Projects List -->
                    <div class="space-y-4">
                        @forelse ($projects as $project)
                            <!-- Custom Project Card -->
                            <a href="{{ route('projects.show', $project->id) }}"
                                class="group block !bg-white !rounded-[24px] overflow-hidden !border !border-slate-200 !shadow-[0_1px_3px_0_rgba(0,0,0,0.05)] transition-all duration-[400ms] ease-[cubic-bezier(0.165,0.84,0.44,1)] hover:!-translate-y-1 hover:!bg-slate-100 hover:!shadow-[0_10px_15px_-3px_rgba(0,0,0,0.05)] hover:!border-slate-300 !no-underline">
                                <div class="flex flex-col md:flex-row md:h-[320px]">
                                    <div class="p-8 md:p-10 flex-1 flex flex-col justify-center overflow-hidden">
                                        <div class="mb-2 flex items-center gap-2">
                                            <span class="inline-block w-2 h-2 !bg-brand rounded-full"></span>
                                            <span class="text-[0.75rem] font-bold uppercase tracking-wide !text-slate-500">Web Application</span>
                                        </div>
                                        <h2 class="text-2xl font-bold !text-slate-800 mb-3 whitespace-nowrap overflow-hidden text-ellipsis">{{ $project->title }}</h2>
                                        <p class="!text-slate-500 text-[0.95rem] leading-normal mb-6 line-clamp-2">{{ $project->description }}</p>

                                        <div class="inline-flex items-center gap-2 font-semibold text-[0.9rem] !text-brand">
                                            <span>Explore Project</span>
                                            <i class="bi bi-arrow-up-right transition-transform duration-200 group-hover:translate-x-[3px] group-hover:-translate-y-[3px]"></i>
                                        </div>
                                    </div>
                                    <div class="flex-1 overflow-hidden !bg-slate-100 h-60 md:h-full">
                                        @if (!empty($project->image))
                                            <img src="{{ asset($project->image) }}" alt="{{ $project->title }}"
                                                class="w-full h-full object-cover transition-transform duration-[600ms] ease-[cubic-bezier(0.165,0.84,0.44,1)] group-hover:scale-105" />
                                        @else
                                            <div
                                                class="flex h-full w-full items-center justify-center bg-slate-100 text-slate-400">
                                                No Image
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </a>
                        @empty
                            <div class="text-center py-12 !bg-white !rounded-2xl !border !border-slate-200 !shadow-sm">
                                <i class="bi bi-folder-x mb-3 block text-4xl !text-brand"></i>
                                <h4 class="mb-2 font-bold !text-slate-800">No matching projects</h4>
                                <p class="mb-4 text-sm !text-slate-500">We were unable to find any results that match your search or selected filter..</p>
                                <a href="{{ route('front.projects') }}"
                                    class="inline-block rounded-full border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm hover:bg-slate-50"> View all projects </a>
                            </div>
                        @endforelse
                    </div>

                    <!-- Custom Circular Pagination Section (No container background, styled as brand circles) -->
                    @if ($projects->hasPages())
                        <div class="mt-8 flex justify-center">
                            <nav role="navigation" aria-label="Pagination Navigation" class="flex items-center gap-2">
                                {{-- Previous Page Link --}}
                                @if ($projects->onFirstPage())
                                    <span class="flex items-center justify-center w-10 h-10 rounded-full border border-slate-200 bg-slate-100 text-slate-400 cursor-not-allowed">
                                        <i class="bi bi-chevron-left text-xs"></i>
                                    </span>
                                @else
                                    <a href="{{ $projects->previousPageUrl() }}" rel="prev" class="flex items-center justify-center w-10 h-10 rounded-full border border-slate-200 bg-white text-slate-700 hover:border-brand hover:text-brand transition-all shadow-sm">
                                        <i class="bi bi-chevron-left text-xs"></i>
                                    </a>
                                @endif

                                {{-- Pagination Elements --}}
                                @foreach ($projects->getUrlRange(1, $projects->lastPage()) as $page => $url)
                                    @if ($page == $projects->currentPage())
                                        <span class="flex items-center justify-center w-10 h-10 rounded-full bg-brand text-white font-semibold text-sm shadow-sm shadow-brand/30">
                                            {{ $page }}
                                        </span>
                                    @else
                                        <a href="{{ $url }}" class="flex items-center justify-center w-10 h-10 rounded-full border border-slate-200 bg-white text-slate-700 font-medium text-sm hover:border-brand hover:text-brand transition-all shadow-sm">
                                            {{ $page }}
                                        </a>
                                    @endif
                                @endforeach

                                {{-- Next Page Link --}}
                                @if ($projects->hasMorePages())
                                    <a href="{{ $projects->nextPageUrl() }}" rel="next" class="flex items-center justify-center w-10 h-10 rounded-full border border-slate-200 bg-white text-slate-700 hover:border-brand hover:text-brand transition-all shadow-sm">
                                        <i class="bi bi-chevron-right text-xs"></i>
                                    </a>
                                @else
                                    <span class="flex items-center justify-center w-10 h-10 rounded-full border border-slate-200 bg-slate-100 text-slate-400 cursor-not-allowed">
                                        <i class="bi bi-chevron-right text-xs"></i>
                                    </span>
                                @endif
                            </nav>
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action Section -->
    <section class="relative overflow-hidden !bg-gradient-to-br !from-slate-800 !to-slate-900 py-5">
        <div class="mx-auto max-w-7xl px-4 py-5 text-center">
            <h2 class="mb-3 text-4xl font-bold !text-white">Let's build something extraordinary together</h2>
            <p class="!text-white/50 mb-4 mx-auto max-w-[600px]">Have a project in mind or want to collaborate?
                Reach out and let's turn your ideas into reality.</p>
            <a class="inline-flex items-center gap-3 px-9 py-3.5 !bg-white !text-slate-800 font-bold !rounded-full !no-underline !shadow-[0_4px_6px_-1px_rgba(0,0,0,0.1)] transition-all duration-300 hover:!bg-brand hover:!text-white hover:!-translate-y-0.5 hover:!shadow-[0_10px_15px_-3px_rgba(140,65,97,0.3)]"
                href="{{ route('front.contact') }}">
                <span>Get in Touch</span>
                <i class="bi bi-arrow-right"></i>
            </a>
        </div>
    </section>

@endsection
