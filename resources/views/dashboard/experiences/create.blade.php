<x-app-layout>
    <div class="py-10 bg-slate-50/50 min-h-screen">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- رأس الصفحة -->
            <div class="flex items-center justify-between bg-white p-8 rounded-3xl shadow-xs border border-slate-200">
                <div>
                    <h2 class="font-bold text-2xl text-slate-800 tracking-tight flex items-center gap-2">
                        Add New Experience <span>💡</span>
                    </h2>
                    <p class="text-sm text-slate-500 font-normal mt-1">
                        Add a new professional work history and experience details.
                    </p>
                </div>
                <a href="{{ route('experiences.index') }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-white text-slate-700 font-medium text-sm rounded-2xl border border-slate-200 hover:bg-slate-50 transition-all shadow-xs">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    All Experiences
                </a>
            </div>

            <!-- نموذج الإدخال داخل الكارت الفخم -->
            <div class="bg-white rounded-3xl shadow-xs border border-slate-200 overflow-hidden">
                <div class="p-8">
                    <form action="{{ route('experiences.store') }}" method="POST" class="space-y-6">
                        @csrf

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Title -->
                            <div>
                                <x-input-label for="title" :value="__('Title')" class="text-slate-700 font-semibold mb-1" />
                                <x-text-input id="title" class="block mt-1 w-full rounded-2xl border-slate-200 focus:border-[#8c4161] focus:ring-[#8c4161] shadow-2xs" type="text" name="title" :value="old('title')" required autofocus autocomplete="title" placeholder="e.g. Senior Software Engineer" />
                                <x-input-error :messages="$errors->get('title')" class="mt-2" />
                            </div>

                            <!-- Company -->
                            <div>
                                <x-input-label for="company" :value="__('Company')" class="text-slate-700 font-semibold mb-1" />
                                <x-text-input id="company" class="block mt-1 w-full rounded-2xl border-slate-200 focus:border-[#8c4161] focus:ring-[#8c4161] shadow-2xs" type="text" name="company" :value="old('company')" required autocomplete="company" placeholder="e.g. Tech Solutions Inc." />
                                <x-input-error :messages="$errors->get('company')" class="mt-2" />
                            </div>
                        </div>

                        <!-- Location -->
                        <div>
                            <x-input-label for="location" :value="__('Location')" class="text-slate-700 font-semibold mb-1" />
                            <x-text-input id="location" class="block mt-1 w-full rounded-2xl border-slate-200 focus:border-[#8c4161] focus:ring-[#8c4161] shadow-2xs" type="text" name="location" :value="old('location')" required autocomplete="location" placeholder="e.g. San Francisco, CA / Remote" />
                            <x-input-error :messages="$errors->get('location')" class="mt-2" />
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Start Date -->
                            <div>
                                <x-input-label for="start_date" :value="__('Start Date')" class="text-slate-700 font-semibold mb-1" />
                                <x-text-input id="start_date" class="block mt-1 w-full rounded-2xl border-slate-200 focus:border-[#8c4161] focus:ring-[#8c4161] shadow-2xs" type="date" name="start_date" :value="old('start_date')" required autocomplete="start_date" />
                                <x-input-error :messages="$errors->get('start_date')" class="mt-2" />
                            </div>

                            <!-- End Date -->
                            <div>
                                <x-input-label for="end_date" :value="__('End Date')" class="text-slate-700 font-semibold mb-1" />
                                <x-text-input id="end_date" class="block mt-1 w-full rounded-2xl border-slate-200 focus:border-[#8c4161] focus:ring-[#8c4161] shadow-2xs" type="date" name="end_date" :value="old('end_date')" autocomplete="end_date" />
                                <x-input-error :messages="$errors->get('end_date')" class="mt-2" />
                            </div>
                        </div>

                        <!-- Description -->
                        <div>
                            <x-input-label for="description" :value="__('Description')" class="text-slate-700 font-semibold mb-1" />
                            <textarea id="description" name="description" rows="5" class="block mt-1 w-full border-slate-200 focus:border-[#8c4161] focus:ring-[#8c4161] rounded-2xl shadow-2xs text-sm text-slate-700" required autocomplete="description" placeholder="Describe your key responsibilities and achievements...">{{ old('description') }}</textarea>
                            <x-input-error :messages="$errors->get('description')" class="mt-2" />
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                            <a href="{{ route('experiences.index') }}" class="px-5 py-2.5 bg-slate-100 text-slate-700 font-medium text-sm rounded-2xl hover:bg-slate-200 transition-all">
                                Cancel
                            </a>
                            <button type="submit"
                                    class="px-6 py-2.5 text-white font-medium text-sm rounded-2xl transition-all shadow-sm hover:shadow-md hover:opacity-90"
                                    style="background: linear-gradient(135deg, #8c4161 0%, #b86287 100%);">
                                Save Experience
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
