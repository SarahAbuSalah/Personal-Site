<x-app-layout>
    <div class="py-10 bg-slate-50/50 min-h-screen">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- رأس الصفحة -->
            <div class="flex items-center justify-between bg-white p-8 rounded-3xl shadow-xs border border-slate-200">
                <div>
                    <h2 class="font-bold text-2xl text-slate-800 tracking-tight flex items-center gap-2">
                        Message Details <span>✉️</span>
                    </h2>
                    <p class="text-sm text-slate-500 font-normal mt-1">
                        Review details of the message received from the visitor.
                    </p>
                </div>
                <a href="{{ route('messages.index') }}"
                    class="inline-flex items-center gap-2 px-5 py-2.5 bg-white text-slate-700 font-medium text-sm rounded-2xl border border-slate-200 hover:bg-slate-50 transition-all shadow-xs">
                    <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    All Messages
                </a>
            </div>

            <!-- تفاصيل الرسالة -->
            <div class="bg-white rounded-3xl shadow-xs border border-slate-200 overflow-hidden">
                <div class="p-8 space-y-6">

                    <!-- معلومات المرسل -->
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 pb-6 border-b border-slate-100">
                        <div class="bg-slate-50 p-5 rounded-2xl border border-slate-100">
                            <span
                                class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1">Sender
                                Name</span>
                            <span class="text-slate-800 font-semibold text-base">{{ $message->name }}</span>
                        </div>

                        <div class="bg-slate-50 p-5 rounded-2xl border border-slate-100">
                            <span class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1">Email
                                Address</span>
                            <a href="mailto:{{ $message->email }}"
                                class="font-medium text-base hover:underline break-all" style="color: #8c4161;">
                                {{ $message->email }}
                            </a>
                        </div>

                        <div class="bg-slate-50 p-5 rounded-2xl border border-slate-100">
                            <span class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1">Phone
                                Number</span>
                            @if ($message->phone)
                                <a href="tel:{{ $message->phone }}" class="font-medium text-base hover:underline"
                                    style="color: #8c4161;">
                                    {{ $message->phone }}
                                </a>
                            @else
                                <span class="text-slate-400 italic text-sm">Not provided</span>
                            @endif
                        </div>
                    </div>

                    <!-- محتوى الرسالة -->
                    <div class="space-y-2">
                        <h3 class="text-xs font-semibold uppercase tracking-wider text-slate-400">Message Content</h3>
                        <div
                            class="p-6 bg-slate-50 rounded-2xl border border-slate-100 text-slate-700 leading-relaxed whitespace-pre-wrap font-normal text-sm">
                            {{ $message->message }}
                        </div>
                    </div>

                    <!-- الأزرار السفلية -->
                    <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                        <a href="{{ route('messages.index') }}"
                            class="px-5 py-2.5 bg-slate-100 text-slate-700 font-medium text-sm rounded-2xl hover:bg-slate-200 transition-all">
                            Back to Messages
                        </a>
                        <a href="https://mail.google.com/mail/?view=cm&fs=1&to={{ $message->email }}&su=Re:%20Contact%20Message"
                            target="_blank"
                            class="px-6 py-2.5 text-white font-medium text-sm rounded-2xl transition-all shadow-sm hover:shadow-md hover:opacity-90 inline-flex items-center gap-2"
                            style="background: linear-gradient(135deg, #8c4161 0%, #b86287 100%);">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                                </path>
                            </svg>
                            Reply via Gmail
                        </a>
                    </div>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>
