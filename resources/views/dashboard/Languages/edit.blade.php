<x-app-layout>
    <div class="py-10 bg-slate-50/50 min-h-screen">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- رأس الصفحة -->
            <div class="flex items-center justify-between bg-white p-8 rounded-3xl shadow-xs border border-slate-200">
                <div>
                    <h2 class="font-bold text-2xl text-slate-800 tracking-tight flex items-center gap-2">
                        Edit Language <span>🌐</span>
                    </h2>
                    <p class="text-sm text-slate-500 font-normal mt-1">
                        Update your spoken or written language title.
                    </p>
                </div>
                <a href="{{ route('languages.index') }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-white text-slate-700 font-medium text-sm rounded-2xl border border-slate-200 hover:bg-slate-50 transition-all shadow-xs">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    All Languages
                </a>
            </div>

            <!-- نموذج التعديل داخل الكارت الفخم -->
            <div class="bg-white rounded-3xl shadow-xs border border-slate-200 overflow-hidden">
                <div class="p-8">
                    <form action="{{ route('languages.update', $language->id) }}" method="POST" class="space-y-6">
                        @csrf
                        @method('put')

                        <!-- Title -->
                        <div>
                            <x-input-label for="title" :value="__('Title')" class="text-slate-700 font-semibold mb-1" />
                            <x-text-input id="title" class="block mt-1 w-full rounded-2xl border-slate-200 focus:border-[#8c4161] focus:ring-[#8c4161] shadow-2xs" type="text" name="title" :value="old('title', $language->title)" required autofocus autocomplete="title" />
                            <x-input-error :messages="$errors->get('title')" class="mt-2" />
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                            <a href="{{ route('languages.index') }}" class="px-5 py-2.5 bg-slate-100 text-slate-700 font-medium text-sm rounded-2xl hover:bg-slate-200 transition-all">
                                Cancel
                            </a>
                            <button type="submit"
                                    class="px-6 py-2.5 text-white font-medium text-sm rounded-2xl transition-all shadow-sm hover:shadow-md hover:opacity-90"
                                    style="background: linear-gradient(135deg, #8c4161 0%, #b86287 100%);">
                                Update Language
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
