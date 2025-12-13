<x-app-layout>
    <x-slot name="header">
        <div class="flex item-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Site Settings') }}
            </h2>
        </div>

    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form action="{{ route('settings') }}" method="POST">
                        @csrf
                        @method('put')
                        <div>
                            <x-input-label for="site_name" :value="__('Site Name')" />
                            <x-text-input id="site_name" class="block mt-1 w-full" type="text" name="site_name" :value="old('site_name' , $settings['site_name'] ?? '')" autocomplete="site_name" />
                            <x-input-error :messages="$errors->get('site_name')" class="mt-2" />
                        </div>
                        <div class="mt-4">
                            <x-input-label for="facebook" :value="__('Facebook')" />
                            <x-text-input id="facebook" class="block mt-1 w-full" type="text" name="facebook" :value="old('facebook' , $settings['facebook'] ?? '')" autocomplete="facebook" />
                            <x-input-error :messages="$errors->get('facebook')" class="mt-2" />
                        </div>
                        <div class="mt-4">
                            <x-input-label for="twitter" :value="__('Twitter')" />
                            <x-text-input id="twitter" class="block mt-1 w-full" type="text" name="twitter" :value="old('twitter' , $settings['twitter'] ?? '')" autocomplete="twitter" />
                            <x-input-error :messages="$errors->get('twitter')" class="mt-2" />
                        </div>
                        <div class="mt-4">
                            <x-input-label for="linkedin" :value="__('Linkedin')" />
                            <x-text-input id="linkedin" class="block mt-1 w-full" type="text" name="linkedin" :value="old('linkedin' , $settings['linkedin'] ?? '')" autocomplete="linkedin" />
                            <x-input-error :messages="$errors->get('linkedin')" class="mt-2" />
                        </div>
                        <div class="mt-4">
                            <x-input-label for="github" :value="__('Github')" />
                            <x-text-input id="github" class="block mt-1 w-full" type="text" name="github" :value="old('github' , $settings['github'] ?? '')" autocomplete="github" />
                            <x-input-error :messages="$errors->get('github')" class="mt-2" />
                        </div>
                        <button class="bg-gray-500 text-white mt-4 px-2 py-1 rounded hover:bg-gray-700 duration-300 " type="submit">Save</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>





