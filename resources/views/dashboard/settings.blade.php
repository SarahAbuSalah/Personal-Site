<x-app-layout>
    <div class="py-10 bg-slate-100 min-h-screen">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- رأس الصفحة -->
            <div class="flex items-center justify-between bg-white p-8 rounded-2xl shadow-sm border border-slate-200 ">
                <div>
                    <h2 class="font-bold text-2xl text-slate-800 tracking-tight flex items-center gap-2">
                        Site Settings <span>⚙️</span>
                    </h2>
                    <p class="text-sm text-slate-500 font-normal mt-1">
                        Manage your website general information and social media links.
                    </p>
                </div>
            </div>

            <!-- فورم الإعدادات -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="p-8">

                    <!-- Flash Message for Success -->
                    @if (session('success'))
                        <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl text-sm font-medium flex items-center gap-2"
                            role="alert">
                            <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 13l4 4L19 7"></path>
                            </svg>
                            <span>{{ session('success') }}</span>
                        </div>
                    @endif

                    <!-- الفورم الوحيدة والشاملة -->
                    <form action="{{ route('settings.update') }}" method="POST" enctype="multipart/form-data"
                        class="space-y-6">
                        @csrf
                        @method('PUT') <!-- أو POST حسب ما هو معرف في الـ Route لديكِ -->

                        <!-- Site Name -->
                        <div>
                            <x-input-label for="site_name" :value="__('Site Name')" class="text-slate-700 font-medium mb-1" />
                            <input id="site_name"
                                class="block w-full rounded-xl border-slate-200 shadow-sm transition-all"
                                style="border-color: #cbd5e1;"
                                onfocus="this.style.borderColor='#8c4161'; this.style.boxShadow='0 0 0 3px rgba(140, 65, 97, 0.15)';"
                                onblur="this.style.borderColor='#cbd5e1'; this.style.boxShadow='none';" type="text"
                                name="site_name" value="{{ old('site_name', $settings['site_name'] ?? '') }}"
                                autocomplete="site_name" />
                            <x-input-error :messages="$errors->get('site_name')" class="mt-2" />
                        </div>

                        <!-- Social Media Grid -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 pt-2">
                            <!-- Facebook -->
                            <div>
                                <x-input-label for="facebook" :value="__('Facebook')"
                                    class="text-slate-700 font-medium mb-1" />
                                <input id="facebook"
                                    class="block w-full rounded-xl border-slate-200 shadow-sm transition-all"
                                    style="border-color: #cbd5e1;"
                                    onfocus="this.style.borderColor='#8c4161'; this.style.boxShadow='0 0 0 3px rgba(140, 65, 97, 0.15)';"
                                    onblur="this.style.borderColor='#cbd5e1'; this.style.boxShadow='none';"
                                    type="text" name="facebook"
                                    value="{{ old('facebook', $settings['facebook'] ?? '') }}"
                                    autocomplete="facebook" />
                                <x-input-error :messages="$errors->get('facebook')" class="mt-2" />
                            </div>

                            <!-- Twitter -->
                            <div>
                                <x-input-label for="twitter" :value="__('Twitter')"
                                    class="text-slate-700 font-medium mb-1" />
                                <input id="twitter"
                                    class="block w-full rounded-xl border-slate-200 shadow-sm transition-all"
                                    style="border-color: #cbd5e1;"
                                    onfocus="this.style.borderColor='#8c4161'; this.style.boxShadow='0 0 0 3px rgba(140, 65, 97, 0.15)';"
                                    onblur="this.style.borderColor='#cbd5e1'; this.style.boxShadow='none';"
                                    type="text" name="twitter"
                                    value="{{ old('twitter', $settings['twitter'] ?? '') }}" autocomplete="twitter" />
                                <x-input-error :messages="$errors->get('twitter')" class="mt-2" />
                            </div>

                            <!-- Linkedin -->
                            <div>
                                <x-input-label for="linkedin" :value="__('Linkedin')"
                                    class="text-slate-700 font-medium mb-1" />
                                <input id="linkedin"
                                    class="block w-full rounded-xl border-slate-200 shadow-sm transition-all"
                                    style="border-color: #cbd5e1;"
                                    onfocus="this.style.borderColor='#8c4161'; this.style.boxShadow='0 0 0 3px rgba(140, 65, 97, 0.15)';"
                                    onblur="this.style.borderColor='#cbd5e1'; this.style.boxShadow='none';"
                                    type="text" name="linkedin"
                                    value="{{ old('linkedin', $settings['linkedin'] ?? '') }}"
                                    autocomplete="linkedin" />
                                <x-input-error :messages="$errors->get('linkedin')" class="mt-2" />
                            </div>

                            <!-- Github -->
                            <div>
                                <x-input-label for="github" :value="__('Github')"
                                    class="text-slate-700 font-medium mb-1" />
                                <input id="github"
                                    class="block w-full rounded-xl border-slate-200 shadow-sm transition-all"
                                    style="border-color: #cbd5e1;"
                                    onfocus="this.style.borderColor='#8c4161'; this.style.boxShadow='0 0 0 3px rgba(140, 65, 97, 0.15)';"
                                    onblur="this.style.borderColor='#cbd5e1'; this.style.boxShadow='none';"
                                    type="text" name="github" value="{{ old('github', $settings['github'] ?? '') }}"
                                    autocomplete="github" />
                                <x-input-error :messages="$errors->get('github')" class="mt-2" />
                            </div>
                        </div>

                        <!-- Profile Image Upload Field -->
                        <div class="pt-2">
                            <label for="profile_image" class="block text-slate-700 font-medium mb-1">Profile
                                Image</label>
                            <input type="file"
                                class="block w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-slate-50 file:text-slate-700 hover:file:bg-slate-100 transition-all"
                                id="profile_image" name="profile_image">
                            <x-input-error :messages="$errors->get('profile_image')" class="mt-2" />
                        </div>

                        <!-- Submit Button -->
                        <div class="flex items-center justify-end pt-6 border-t border-slate-100">
                            <button type="submit"
                                class="px-6 py-2.5 text-white font-medium text-sm rounded-xl transition-all shadow-sm"
                                style="background: linear-gradient(135deg, #8c4161 0%, #b86287 100%);"
                                onmouseover="this.style.opacity='0.9';" onmouseout="this.style.opacity='1';">
                                {{ __('Save Changes') }}
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
