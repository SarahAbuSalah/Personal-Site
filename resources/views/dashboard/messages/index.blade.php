<x-app-layout>
    <div class="py-10 bg-slate-50/50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- رأس الصفحة -->
            <div
                class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 bg-white p-8 rounded-3xl shadow-xs border border-slate-200">
                <div>
                    <h2 class="font-bold text-2xl text-slate-800 tracking-tight flex items-center gap-2">
                        Messages <span>💬</span>
                    </h2>
                    <p class="text-sm text-slate-500 font-normal mt-1">
                        View and manage messages received from visitors.
                    </p>
                </div>
            </div>

            <!-- نموذج البحث، الترتيب، والفلترة (فوق الجدول) -->
            <div class="mb-6">
                <form action="{{ route('messages.index') }}" method="GET">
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
                                placeholder="Search by name or email..."
                                class="w-full pl-11 pr-4 py-3 bg-white border border-slate-200 rounded-2xl text-sm focus:outline-none focus:border-slate-400 shadow-xs">
                        </div>

                        <!-- Status Filter -->
                        <div class="w-full md:w-48">
                            <select name="status" onchange="this.form.submit()"
                                class="w-full px-4 py-3 bg-white border border-slate-200 rounded-2xl text-sm text-slate-700 focus:outline-none focus:border-slate-400 shadow-xs cursor-pointer">
                                <option value=""> All Messages</option>
                                <option value="unread" {{ request('status') == 'unread' ? 'selected' : '' }}> Unread
                                    Only</option>
                                <option value="read" {{ request('status') == 'read' ? 'selected' : '' }}> Read Only
                                </option>
                            </select>
                        </div>

                        <!-- Sort Dropdown -->
                        <div class="w-full md:w-48">
                            <select name="sort" onchange="this.form.submit()"
                                class="w-full px-4 py-3 bg-white border border-slate-200 rounded-2xl text-sm text-slate-700 focus:outline-none focus:border-slate-400 shadow-xs cursor-pointer">
                                <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}> Latest
                                </option>
                                <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}> Oldest
                                </option>
                            </select>
                        </div>

                        <!-- Reset Filter Button -->
                        @if (request('search') || request('status') || (request('sort') && request('sort') != 'latest'))
                            <a href="{{ route('messages.index') }}"
                                class="px-4 py-3 bg-slate-100 text-slate-600 rounded-2xl text-sm font-medium hover:bg-slate-200 transition-colors flex items-center justify-center">
                                Reset Filter
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            <!-- جدول البيانات داخل الكارت الفخم -->
            <div class="bg-white rounded-3xl shadow-xs border border-slate-200 overflow-hidden">
                <div class="p-8">
                    <div class="overflow-x-auto rounded-2xl border border-slate-100 shadow-xs">
                        <table class="w-full text-sm text-left text-slate-600">
                            <thead
                                class="bg-slate-50/80 text-slate-800 font-bold uppercase text-[11px] tracking-wider border-b border-slate-100">
                                <tr>
                                    <th scope="col" class="px-6 py-4 text-center">#</th>
                                    <th scope="col" class="px-6 py-4">Name</th>
                                    <th scope="col" class="px-6 py-4">Email</th>
                                    <th scope="col" class="px-6 py-4 text-center">Status</th>
                                    <th scope="col" class="px-6 py-4 text-center">Actions</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-slate-100 bg-white">
                                @forelse ($messages as $message)
                                    <tr
                                        class="{{ !$message->is_read ? 'bg-amber-50/40' : '' }} hover:bg-slate-50/50 transition-colors duration-150">
                                        <td
                                            class="px-6 py-4 font-semibold text-slate-900 text-center whitespace-nowrap">
                                            {{ $message->id }}
                                        </td>
                                        <td class="px-6 py-4 font-bold text-slate-900">
                                            <div class="flex items-center gap-2">
                                                <div
                                                    class="w-6 h-6 rounded-lg bg-slate-100 flex items-center justify-center text-xs">
                                                    <i class="fa-solid fa-envelope"></i></div>
                                                {{ $message->name }}
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 text-slate-600">
                                            <a href="mailto:{{ $message->email }}" class="font-medium hover:underline"
                                                style="color: #8c4161;">
                                                {{ $message->email }}
                                            </a>
                                        </td>
                                        <td class="px-6 py-4 text-center whitespace-nowrap">
                                            @if (!$message->is_read)
                                                <span
                                                    class="px-2.5 py-1 bg-rose-100 text-rose-700 font-bold text-[10px] rounded-full uppercase tracking-wider animate-pulse">
                                                    New
                                                </span>
                                            @else
                                                <span
                                                    class="px-2.5 py-1 bg-slate-100 text-slate-500 font-medium text-[10px] rounded-full uppercase tracking-wider">
                                                    Read
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 text-center whitespace-nowrap">
                                            <a class="inline-flex items-center px-3 py-1.5 bg-slate-100 text-slate-700 font-medium text-xs rounded-xl hover:bg-slate-200 transition-colors"
                                                href="{{ route('messages.show', $message->id) }}">
                                                Show
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-6 py-12 text-center">
                                            <div class="flex flex-col items-center justify-center space-y-3">
                                                <div
                                                    class="w-12 h-12 rounded-2xl bg-slate-50 flex items-center justify-center text-slate-400 border border-slate-200">
                                                    <svg class="w-6 h-6" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="1.5"
                                                            d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z">
                                                        </path>
                                                    </svg>
                                                </div>
                                                <p class="text-sm text-slate-500 font-medium">No messages found.</p>
                                                <p class="text-xs text-slate-400">Try changing your search query or
                                                    filter options.</p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- أزرار الترقيم (Pagination) -->
                    <div class="mt-6">
                        {{ $messages->appends(request()->all())->links() }}
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
