@extends('front.master')

@section('title', $project->title . ' | ' . env('APP_NAME'))

@section('content')

    <header class="!bg-slate-50 min-h-[85vh] flex items-center py-8">
        <div class="mx-auto w-full max-w-7xl px-4 py-4 lg:px-5">

            <!-- Back Button -->
            <div class="mb-6 flex justify-center">
                <div class="w-full lg:max-w-5xl">
                    <a href="{{ route('front.projects') }}"
                        class="inline-flex items-center gap-2 rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-[0.9rem] font-semibold text-slate-700 no-underline transition-all duration-300 hover:-translate-y-0.5 hover:border-slate-300 hover:bg-slate-50 hover:text-slate-900 shadow-sm">
                        <i class="bi bi-arrow-left"></i> Back to Projects
                    </a>
                </div>
            </div>

            <!-- Project Details Card -->
            <div class="flex justify-center">
                <div class="w-full lg:max-w-5xl">
                    <div class="!bg-white !rounded-[32px] !border !border-slate-200 !shadow-sm overflow-hidden p-6 md:p-10">
                        <div class="grid items-center gap-10 lg:grid-cols-2">

                            <!-- Content Side -->
                            <div>
                                <div class="mb-4 flex items-center gap-2">
                                    <span class="inline-block w-2 h-2 !bg-brand rounded-full"></span>
                                    <span class="text-[0.75rem] font-bold uppercase tracking-wide !text-slate-500">Web Application</span>
                                </div>

                                <h1 class="mb-4 text-3xl md:text-4xl font-bold leading-tight !text-slate-800">
                                    {{ $project->title }}
                                </h1>

                                <p class="mb-8 text-[1rem] leading-relaxed !text-slate-500">
                                    {{ $project->description }}
                                </p>

                                @if(!empty($project->link))
                                    <div class="flex gap-3">
                                        <a href="{{ $project->link }}" target="_blank"
                                            class="inline-flex items-center gap-2 rounded-full bg-slate-800 px-6 py-3.5 font-semibold text-white no-underline shadow-md transition-all duration-300 hover:-translate-y-0.5 hover:bg-brand hover:shadow-brand-md">
                                            <span>Live Preview</span>
                                            <i class="bi bi-arrow-up-right"></i>
                                        </a>
                                    </div>
                                @endif
                            </div>

                            <!-- Image Side -->
                            <div>
                                <div class="aspect-[4/3] overflow-hidden rounded-2xl border border-slate-200 bg-slate-100 shadow-sm">
                                    @if(!empty($project->image))
                                        <img class="h-full w-full object-cover transition-transform duration-500 hover:scale-105" src="{{ asset($project->image) }}" alt="{{ $project->title }}" />
                                    @else
                                        <div class="flex h-full w-full items-center justify-center text-slate-400">
                                            <i class="bi bi-image text-4xl"></i>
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
