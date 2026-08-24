<x-app-layout>
    <div class="py-10 bg-slate-50/50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- رأس الصفحة -->
            <div
                class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 bg-white p-8 rounded-3xl shadow-xs border border-slate-200">
                <div>
                    <h2 class="font-bold text-2xl text-slate-800 tracking-tight flex items-center gap-2">
                        Educations Management <span>🎓</span>
                    </h2>
                    <p class="text-sm text-slate-500 font-normal mt-1">
                        Manage your academic background and educational degrees.
                    </p>
                </div>
                <a href="{{ route('education.create') }}"
                    class="inline-flex items-center gap-2 px-5 py-2.5 text-white font-medium text-sm rounded-xl transition-all shadow-sm hover:shadow-md hover:opacity-90"
                    style="background: linear-gradient(135deg, #8c4161 0%, #b86287 100%);">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    Add New Education
                </a>
            </div>
            <div class="mb-6">
                <form action="{{ route('education.index') }}" method="GET">
                    <div class="flex flex-col md:flex-row gap-3">
                        <!-- Search Bar -->
                        <div class="relative flex-1">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </span>
                            <input type="text" name="search" value="{{ request('search') }}"
                                placeholder="Search education (institution, degree, location)..."
                                class="w-full pl-11 pr-4 py-3 bg-white border border-slate-200 rounded-2xl text-sm focus:outline-none focus:border-slate-400 shadow-xs">
                        </div>

                        <!-- Sort Dropdown (Filter) -->
                        <div class="w-full md:w-64">
                            <select name="sort" onchange="this.form.submit()"
                                class="w-full px-4 py-3 bg-white border border-slate-200 rounded-2xl text-sm text-slate-700 focus:outline-none focus:border-slate-400 shadow-xs cursor-pointer">
                                <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Latest Added
                                </option>
                                <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Oldest Added
                                </option>
                                <option value="name_asc" {{ request('sort') == 'name_asc' ? 'selected' : '' }}>
                                    Institution (A-Z)</option>
                                <option value="name_desc" {{ request('sort') == 'name_desc' ? 'selected' : '' }}>
                                    Institution (Z-A)</option>
                            </select>
                        </div>

                        <!-- Reset Button if Search or Filter is Active -->
                        @if (request('search') || (request('sort') && request('sort') != 'latest'))
                            <a href="{{ route('education.index') }}"
                                class="px-4 py-3 bg-slate-100 text-slate-600 rounded-2xl text-sm font-medium hover:bg-slate-200 transition-colors flex items-center justify-center">
                                Reset Filter
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            <div class="bg-white rounded-3xl shadow-xs border border-slate-200 overflow-hidden">
                <div class="p-8">
                    <div class="overflow-x-auto rounded-2xl border border-slate-100 shadow-sm">
                        <table class="w-full text-sm text-left text-slate-600">
                            <thead
                                class="bg-slate-50/80 text-slate-800 font-bold uppercase text-[11px] tracking-wider border-b border-slate-200">
                                <tr>
                                    <th scope="col" class="px-6 py-4 text-center">#</th>
                                    <th scope="col" class="px-6 py-4">College</th>
                                    <th scope="col" class="px-6 py-4">Location</th>
                                    <th scope="col" class="px-6 py-4">Degree</th>
                                    <th scope="col" class="px-6 py-4 text-center">Duration</th>
                                    <th scope="col" class="px-6 py-4 text-center">Actions</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-slate-100 bg-white">
                                @forelse ($educations as $education)
                                    <tr class="hover:bg-slate-50/50 transition-colors duration-150">
                                        <td
                                            class="px-6 py-4 font-semibold text-slate-900 text-center whitespace-nowrap">
                                            {{ $education->id }}
                                        </td>
                                        <td class="px-6 py-4 font-bold text-slate-900">
                                            <div class="flex items-center gap-3">
                                                <div
                                                    class="w-8 h-8 rounded-xl bg-[#8c4161]/10 flex items-center justify-center text-sm shadow-sm border border-[#8c4161]/20">
                                                    <i class="fa-solid fa-building-columns"></i>
                                                </div>
                                                {{ $education->collage }}
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 text-slate-500">
                                            {{ $education->location }}
                                        </td>
                                        <td class="px-6 py-4 text-slate-700 font-medium">
                                            {{ $education->degree }}
                                        </td>
                                        <td class="px-6 py-4 text-slate-500 text-center whitespace-nowrap">
                                            <span
                                                class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-slate-50 border border-slate-200 text-xs font-medium text-slate-600">
                                                {{ $education->start_date }} - {{ $education->end_date ?? 'Present' }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-center whitespace-nowrap space-x-2">
                                            <a class="inline-flex items-center px-3 py-1.5 bg-slate-100 text-slate-700 font-medium text-xs rounded-xl hover:bg-slate-200 transition-colors"
                                                href="{{ route('education.edit', $education->id) }}">
                                                Edit
                                            </a>

                                            <form class="inline"
                                                action="{{ route('education.destroy', $education->id) }}"
                                                method="POST">
                                                @csrf
                                                @method('delete')
                                                <button onclick="return confirm('Are You Sure ?!')"
                                                    class="inline-flex items-center px-3 py-1.5 bg-red-50 text-red-600 font-medium text-xs rounded-xl hover:bg-red-100 transition-colors">
                                                    Delete
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-6 py-12 text-center">
                                            <div class="flex flex-col items-center justify-center space-y-3">
                                                <div
                                                    class="w-14 h-14 rounded-2xl bg-[#8c4161]/10 flex items-center justify-center text-[#8c4161] border border-[#8c4161]/20 shadow-sm">
                                                    <svg class="w-7 h-7" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="1.5" d="M12 14l9-5-9-5-9 5 9 5z"></path>
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="1.5"
                                                            d="M12 14l6.16-3.422a12.083 12.083 0.011.665-6.16 3.422z">
                                                        </path>
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="1.5" d="M12 14v7"></path>
                                                    </svg>
                                                </div>
                                                <p class="text-sm text-slate-600 font-medium">No educations found.</p>
                                                <p class="text-xs text-slate-400">Try changing your search query or add
                                                    a new education.</p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- أزرار الترقيم (Pagination) مع الحفاظ على معاملات البحث والترتيب -->
                    <div class="mt-6">
                        {{ $educations->appends(request()->all())->links() }}
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
