<x-app-layout>
    <div class="py-10 bg-slate-100 min-h-screen ">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 bg-white p-8 rounded-2xl shadow-sm border border-slate-200 ">
                <div>
                    <h2 class="font-bold text-2xl text-slate-800 tracking-tight flex items-center gap-2">
                        Welcome back, {{ Auth::user()->name ?? 'Super Admin' }} <i class="fa-solid fa-hands-clapping text-amber-500"></i>
                    </h2>
                    <p class="text-sm text-slate-500 font-normal mt-1">
                        Here's an overview of your portfolio's performance.
                    </p>
                </div>
                <a href="{{ route('projects.create') }}"
                   class="inline-flex items-center gap-2 px-5 py-2.5 text-white font-medium text-sm rounded-xl transition-all shadow-sm"
                   style="background: linear-gradient(135deg, #8c4161 0%, #b86287 100%);"
                   onmouseover="this.style.opacity='0.9';"
                   onmouseout="this.style.opacity='1';">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    Add New Project
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                <!-- Active Projects -->
                <div class="bg-white p-7 rounded-2xl shadow-sm border border-slate-200 flex flex-col justify-between">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-semibold uppercase tracking-wider text-slate-400">Active Projects</span>
                        <div class="w-10 h-10 rounded-xl bg-slate-50 text-slate-600 flex items-center justify-center border border-slate-200">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                      d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z">
                                </path>
                            </svg>
                        </div>
                    </div>
                    <div class="mt-6">
                        <h3 class="text-3xl font-bold text-slate-800 tracking-tight">{{ $activeProjectsCount ?? 0 }}</h3>
                        <p class="text-xs font-medium text-emerald-600 mt-2 flex items-center gap-1">
                            <i class="fa-solid fa-arrow-trend-up"></i> Stored in database
                        </p>
                    </div>
                </div>

                <!-- New Messages -->
                <div class="bg-white p-7 rounded-2xl shadow-sm border border-slate-200 flex flex-col justify-between">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-semibold uppercase tracking-wider text-slate-400">Messages</span>
                        <div class="w-10 h-10 rounded-xl bg-slate-50 text-slate-600 flex items-center justify-center border border-slate-200">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                      d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                                </path>
                            </svg>
                        </div>
                    </div>
                    <div class="mt-6">
                        <h3 class="text-3xl font-bold text-slate-800 tracking-tight">{{ $newMessagesCount ?? 0 }}</h3>
                        <p class="text-xs font-medium text-amber-600 mt-2 flex items-center gap-1">
                            <i class="fa-solid fa-bell"></i> Total messages
                        </p>
                    </div>
                </div>

                <!-- Added Skills -->
                <div class="bg-white p-7 rounded-2xl shadow-sm border border-slate-200 flex flex-col justify-between">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-semibold uppercase tracking-wider text-slate-400">Added Skills</span>
                        <div class="w-10 h-10 rounded-xl bg-slate-50 text-slate-600 flex items-center justify-center border border-slate-200">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                      d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z">
                                </path>
                            </svg>
                        </div>
                    </div>
                    <div class="mt-6">
                        <h3 class="text-3xl font-bold text-slate-800 tracking-tight">{{ $skillsCount ?? 0 }}</h3>
                        <p class="text-xs font-medium text-slate-500 mt-2 flex items-center gap-1">
                            <i class="fa-solid fa-check"></i> Registered skills
                        </p>
                    </div>
                </div>

            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                <!-- Recent Projects Activity -->
                <div class="lg:col-span-2 bg-white p-8 rounded-2xl shadow-sm border border-slate-200 space-y-6">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-5">
                        <div>
                            <h3 class="font-bold text-lg text-slate-800 tracking-tight">Recent Projects</h3>
                            <p class="text-xs text-slate-500 font-normal mt-0.5">Latest updates across your portfolio projects</p>
                        </div>
                        <a href="{{ route('projects.index') }}"
                           class="text-xs font-semibold transition-colors"
                           style="color: #8c4161;"
                           onmouseover="this.style.opacity='0.8';"
                           onmouseout="this.style.opacity='1';">View All</a>
                    </div>

                    <div class="space-y-4">
                        @forelse($recentProjects ?? [] as $project)
                            <div class="flex items-center justify-between py-2 border-b border-slate-50 last:border-0">
                                <div class="flex items-center gap-4">
                                    <div class="w-10 h-10 rounded-xl bg-slate-50 text-slate-600 flex items-center justify-center  border border-slate-200">
                                       <i class="fa-solid fa-rocket text-brand"></i>
                                    </div>
                                    <div>
                                        <h4 class="font-semibold text-sm text-slate-800">
                                            {{ $project->title ?? ($project->name ?? 'Project Item') }}
                                        </h4>
                                        <p class="text-xs text-slate-400 font-normal mt-0.5">ID: {{ $project->id }}</p>
                                    </div>
                                </div>
                                <span class="text-xs text-slate-400 font-normal whitespace-nowrap">
                                    {{ $project->created_at ? $project->created_at->diffForHumans() : '' }}
                                </span>
                            </div>
                        @empty
                            <p class="text-xs text-slate-400 text-center py-4">No projects found in database.</p>
                        @endforelse
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="bg-white p-8 rounded-2xl shadow-sm border border-slate-200 space-y-6">
                    <div>
                        <h3 class="font-bold text-lg text-slate-800 tracking-tight">Quick Actions</h3>
                        <p class="text-xs text-slate-500 font-normal mt-0.5">Frequently used shortcuts</p>
                    </div>

                    <div class="space-y-3">
                        <!-- Manage Experience -->
                        <a href="{{ route('experiences.index') }}"
                           class="flex items-center justify-between p-4 rounded-xl border border-slate-200 transition-all group"
                           onmouseover="this.style.borderColor='#8c4161'; this.style.backgroundColor='#faf5f7';"
                           onmouseout="this.style.borderColor='#e2e8f0'; this.style.backgroundColor='transparent';">
                            <div class="flex items-center gap-3.5">
                                <div class="w-9 h-9 rounded-lg bg-slate-50 flex items-center justify-center text-slate-600 border border-slate-200">
                                   <i class="fa-solid fa-lightbulb text-amber-500"></i>
                                </div>
                                <div>
                                    <h4 class="font-semibold text-xs text-slate-800">Manage Experience</h4>
                                    <p class="text-[11px] text-slate-400 font-normal">View all portfolio experiences</p>
                                </div>
                            </div>
                            <span class="text-slate-400 group-hover:translate-x-1 transition-transform" style="transition: transform 0.2s;">→</span>
                        </a>

                        <!-- Check Messages -->
                        <a href="{{ route('messages') }}"
                           class="flex items-center justify-between p-4 rounded-xl border border-slate-200 transition-all group"
                           onmouseover="this.style.borderColor='#8c4161'; this.style.backgroundColor='#faf5f7';"
                           onmouseout="this.style.borderColor='#e2e8f0'; this.style.backgroundColor='transparent';">
                            <div class="flex items-center gap-3.5">
                                <div class="w-9 h-9 rounded-lg bg-slate-50 flex items-center justify-center text-slate-600 border border-slate-200">
                                   <i class="fa-solid fa-comment text-slate-400"></i>
                                </div>
                                <div>
                                    <h4 class="font-semibold text-xs text-slate-800">Check Messages</h4>
                                    <p class="text-[11px] text-slate-400 font-normal">View client inquiries</p>
                                </div>
                            </div>
                            <span class="text-slate-400 group-hover:translate-x-1 transition-transform" style="transition: transform 0.2s;">→</span>
                        </a>

                        <!-- Settings -->
                        <a href="{{ route('settings') }}"
                           class="flex items-center justify-between p-4 rounded-xl border border-slate-200 transition-all group"
                           onmouseover="this.style.borderColor='#8c4161'; this.style.backgroundColor='#faf5f7';"
                           onmouseout="this.style.borderColor='#e2e8f0'; this.style.backgroundColor='transparent';">
                            <div class="flex items-center gap-3.5">
                                <div class="w-9 h-9 rounded-lg bg-slate-50 flex items-center justify-center text-slate-600 border border-slate-200">
                                   <i class="fa-solid fa-gear text-slate-400"></i>
                                </div>
                                <div>
                                    <h4 class="font-semibold text-xs text-slate-800">Settings</h4>
                                    <p class="text-[11px] text-slate-400 font-normal">Manage site settings</p>
                                </div>
                            </div>
                            <span class="text-slate-400 group-hover:translate-x-1 transition-transform" style="transition: transform 0.2s;">→</span>
                        </a>
                    </div>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>
