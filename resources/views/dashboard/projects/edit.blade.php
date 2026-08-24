<x-app-layout>
    <div class="py-10 bg-slate-50/50 min-h-screen">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- رأس الصفحة -->
            <div class="flex items-center justify-between bg-white p-8 rounded-3xl shadow-xs border border-slate-200">
                <div>
                    <h2 class="font-bold text-2xl text-slate-800 tracking-tight flex items-center gap-2">
                        Edit Project <span>📁</span>
                    </h2>
                    <p class="text-sm text-slate-500 font-normal mt-1">
                        Update your project details, image, description, and link.
                    </p>
                </div>
                <a href="{{ route('projects.index') }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-white text-slate-700 font-medium text-sm rounded-2xl border border-slate-200 hover:bg-slate-50 transition-all shadow-xs">
                    <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    All Projects
                </a>
            </div>

            <!-- نموذج التعديل داخل الكارت الفخم -->
            <div class="bg-white rounded-3xl shadow-xs border border-slate-200 overflow-hidden">
                <div class="p-8">
                    <form action="{{ route('projects.update', $project->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                        @csrf
                        @method('put')

                        <!-- Title -->
                        <div>
                            <x-input-label for="title" :value="__('Title')" class="text-slate-700 font-semibold mb-1" />
                            <x-text-input id="title" class="block mt-1 w-full rounded-2xl border-slate-200 focus:border-slate-800 focus:ring-slate-800 shadow-2xs" type="text" name="title" :value="old('title', $project->title)" required autofocus autocomplete="title" />
                            <x-input-error :messages="$errors->get('title')" class="mt-2" />
                        </div>

                        <!-- Image -->
                        <div>
                            <x-input-label for="image" :value="__('Image')" class="text-slate-700 font-semibold mb-1" />
                            @if($project->image)
                                <div class="mb-3 flex items-center gap-3 p-3 bg-slate-50 rounded-2xl border border-slate-100 w-fit">
                                    <img src="{{ asset($project->image) }}" alt="{{ $project->title }}" class="w-12 h-12 object-cover rounded-xl border border-slate-200">
                                    <span class="text-xs text-slate-500 font-medium">Current Image</span>
                                </div>
                            @endif
                            <x-text-input id="image" class="block mt-1 w-full rounded-2xl border-slate-200 focus:border-slate-800 focus:ring-slate-800 shadow-2xs file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200" type="file" name="image" autocomplete="image" />
                            <x-input-error :messages="$errors->get('image')" class="mt-2" />
                        </div>

                        <!-- Description -->
                        <div>
                            <x-input-label for="description" :value="__('Description')" class="text-slate-700 font-semibold mb-1" />
                            <x-texteara id="description" class="block mt-1 w-full rounded-2xl border-slate-200 focus:border-slate-800 focus:ring-slate-800 shadow-2xs" name="description" required autofocus autocomplete="description" rows="5">
                                {{ old('description', $project->description) }}
                            </x-texteara>
                            <x-input-error :messages="$errors->get('description')" class="mt-2" />
                        </div>

                        <!-- Link -->
                        <div>
                            <x-input-label for="link" :value="__('Link')" class="text-slate-700 font-semibold mb-1" />
                            <x-text-input id="link" class="block mt-1 w-full rounded-2xl border-slate-200 focus:border-slate-800 focus:ring-slate-800 shadow-2xs" type="text" name="link" :value="old('link', $project->link)" autocomplete="link" />
                            <x-input-error :messages="$errors->get('link')" class="mt-2" />
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                            <a href="{{ route('projects.index') }}" class="px-5 py-2.5 bg-slate-100 text-slate-700 font-medium text-sm rounded-2xl hover:bg-slate-200 transition-all">
                                Cancel
                            </a>
                            <button type="submit" class="px-6 py-2.5 text-white font-medium text-sm rounded-2xl transition-all shadow-sm hover:shadow-md hover:opacity-90" style="background: linear-gradient(135deg, #8c4161 0%, #b86287 100%);">
                                Update Project
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
