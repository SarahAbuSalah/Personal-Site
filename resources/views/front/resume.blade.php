@extends('front.master')

@section('title', 'Resume | ' . env('APP_NAME'))

@section('content')
    <!-- Page Content-->
    <div class="!bg-slate-50 min-h-[80vh] py-8 print:!bg-white">
        <div class="mx-auto w-full max-w-7xl px-4 sm:px-6 lg:px-8 py-4 print:!max-w-full print:!p-0">

            <!-- Page Header -->
            <div class="text-center mb-8">
                <span
                    class="inline-block px-4 py-1.5 !bg-slate-100 !text-brand !border !border-slate-200 !rounded-full font-semibold text-[0.8rem] tracking-wide mb-2">
                    <i class="bi bi-stars me-1"></i>My Background
                </span>
                <h1 class="text-3xl sm:text-4xl font-bold tracking-tight !text-slate-800">
                    Professional <span
                        class="!bg-gradient-to-br !from-brand !to-brand-light !bg-clip-text !text-transparent">Resume</span>
                </h1>
                <p class="mt-2 !text-slate-500 text-sm sm:text-base">
                    Professional experience, training, education, skills, and languages
                </p>
            </div>

            <!-- Main Centered Container (Matches the Cards Width) -->
            <div class="flex justify-center">
                <div class="w-full lg:max-w-5xl">
                    <!-- Experience & Training Section-->
                    <section class="mb-8">
                        <div class="mb-4 flex items-center justify-between gap-4">
                            <h2 class="mb-0 text-xl sm:text-2xl font-bold !text-slate-800">
                                Experience & Professional Training
                            </h2>
                            <!-- Download resume button-->
                            <a class="inline-flex items-center gap-2 rounded-full bg-slate-700 px-4 py-2 text-sm font-semibold text-white shadow-sm transition-all duration-300 hover:-translate-y-px hover:bg-slate-900 print:hidden"
                                onclick="window.print()">
                                <i class="bi bi-download"></i> Download Resume
                            </a>
                        </div>

                        <div class="space-y-4">
                            @foreach ($experiences as $exp)
                                <!-- Experience Card -->
                                <div
                                    class="!bg-white !rounded-2xl overflow-hidden !border !border-slate-200 !shadow-[0_1px_3px_0_rgba(0,0,0,0.05)] transition-all duration-[400ms] ease-[cubic-bezier(0.165,0.84,0.44,1)] hover:!-translate-y-0.5 hover:!shadow-[0_8px_12px_-3px_rgba(0,0,0,0.05)] hover:!border-slate-300 print:!shadow-none print:!border print:!border-[#ddd] print:break-inside-avoid">
                                    <div class="p-5 sm:p-6">
                                        <div class="grid items-center gap-6 lg:grid-cols-12">
                                            <div class="text-center lg:col-span-4 lg:text-left">
                                                <div class="rounded-xl border border-slate-100 bg-slate-50 p-3.5">
                                                    <div
                                                        class="mb-1.5 text-xs sm:text-sm font-bold !bg-gradient-to-br !from-brand !to-brand-light !bg-clip-text !text-transparent">
                                                        {{ $exp->start_date }} - {{ $exp->end_date }}
                                                    </div>
                                                    <div class="mb-1 text-base sm:text-lg font-bold !text-slate-800">
                                                        {{ $exp->title }}
                                                    </div>
                                                    <div class="text-xs sm:text-sm font-semibold !text-slate-700">
                                                        {{ $exp->company }}
                                                    </div>
                                                    <div class="text-xs sm:text-sm !text-slate-500">
                                                        {{ $exp->location }}
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="lg:col-span-8">
                                                <div class="leading-relaxed !text-slate-500 text-sm sm:text-[0.95rem]">
                                                    {{ $exp->description }}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </section>

                    <!-- Education Section-->
                    <section class="mb-8">
                        <h2 class="mb-4 text-xl sm:text-2xl font-bold !text-slate-800">Education</h2>

                        <div class="space-y-4">
                            @foreach ($educations as $edu)
                                <!-- Education Card -->
                                <div
                                    class="!bg-white !rounded-2xl overflow-hidden !border !border-slate-200 !shadow-[0_1px_3px_0_rgba(0,0,0,0.05)] transition-all duration-[400ms] ease-[cubic-bezier(0.165,0.84,0.44,1)] hover:!-translate-y-0.5 hover:!shadow-[0_8px_12px_-3px_rgba(0,0,0,0.05)] hover:!border-slate-300 print:!shadow-none print:!border print:!border-[#ddd] print:break-inside-avoid">
                                    <div class="p-5 sm:p-6">
                                        <div class="grid items-center gap-6 lg:grid-cols-12">
                                            <div class="text-center lg:col-span-4 lg:text-left">
                                                <div class="rounded-xl border border-slate-100 bg-slate-50 p-3.5">
                                                    <div
                                                        class="mb-1.5 text-xs sm:text-sm font-bold !bg-gradient-to-br !from-brand !to-brand-light !bg-clip-text !text-transparent">
                                                        {{ \Carbon\Carbon::parse($edu->start_date)->format('Y') }} -
                                                        {{ \Carbon\Carbon::parse($edu->end_date)->format('Y') }}
                                                    </div>
                                                    <div class="mb-1 text-base sm:text-lg font-bold !text-slate-800">
                                                        {{ $edu->collage }}
                                                    </div>
                                                    <div class="mb-1.5 text-xs sm:text-sm font-semibold !text-slate-700">
                                                        {{ $edu->location }}
                                                    </div>
                                                    <div class="text-xs sm:text-sm italic !text-slate-500">
                                                        {{ $edu->degree }}
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="lg:col-span-8">
                                                <div class="leading-relaxed !text-slate-500 text-sm sm:text-[0.95rem]">
                                                    {{ $edu->description }}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </section>

                    <!-- Skills & Languages Section-->
                    <section class="mb-8">
                        <div
                            class="!bg-white !rounded-2xl overflow-hidden !border !border-slate-200 !shadow-[0_1px_3px_0_rgba(0,0,0,0.05)] transition-all duration-[400ms] ease-[cubic-bezier(0.165,0.84,0.44,1)] hover:!-translate-y-0.5 hover:!shadow-[0_8px_12px_-3px_rgba(0,0,0,0.05)] hover:!border-slate-300 print:!shadow-none print:!border print:!border-[#ddd] print:break-inside-avoid">
                            <div class="p-5 sm:p-6">
                                <!-- Professional skills list-->
                                <div class="mb-4 flex items-center">
                                    <div
                                        class="me-3 flex h-10 w-10 items-center justify-center rounded-xl bg-slate-700 text-white shadow-sm">
                                        <i class="bi bi-tools text-base"></i>
                                    </div>
                                    <h3 class="mb-0 text-lg sm:text-xl font-bold !text-slate-800">Professional Skills</h3>
                                </div>
                                <div class="mb-6 grid gap-3 sm:grid-cols-3">
                                    @foreach ($skills as $skill)
                                        <div>
                                            <div
                                                class="flex h-full items-center rounded-xl border border-slate-200 bg-slate-50 p-3 text-sm font-medium !text-slate-700">
                                                <i class="bi bi-check2-circle me-2 text-base !text-brand"></i>
                                                {{ $skill->title }}
                                            </div>
                                        </div>
                                    @endforeach
                                </div>

                                <!-- Languages list-->
                                <div class="mb-0">
                                    <div class="mb-4 flex items-center">
                                        <div
                                            class="me-3 flex h-10 w-10 items-center justify-center rounded-xl bg-slate-700 text-white shadow-sm">
                                            <i class="bi bi-translate text-base"></i>
                                        </div>
                                        <h3 class="mb-0 text-lg sm:text-xl font-bold !text-slate-800">Languages</h3>
                                    </div>
                                    <div class="grid gap-3 sm:grid-cols-3">
                                        @foreach ($languages as $lang)
                                            <div>
                                                <div
                                                    class="flex h-full items-center rounded-xl border border-slate-200 bg-slate-50 p-3 text-sm font-medium !text-slate-700">
                                                    <i class="bi bi-check2-circle me-2 text-base !text-brand"></i>
                                                    {{ $lang->title }}
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>

                    <!-- Pagination Section -->
                    @if (method_exists($experiences, 'hasPages') && $experiences->hasPages())
                        <div class="mt-6 flex justify-center print:hidden">
                            <div class="bg-white px-4 py-2.5 rounded-2xl border border-slate-200 shadow-sm">
                                {{ $experiences->links() }}
                            </div>
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </div>
@endsection
