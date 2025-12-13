<x-app-layout>
    <x-slot name="header">
        <div class="flex item-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Edit Your Projects') }}
            </h2>


            <a class="bg-gray-500 text-white px-2 py-1 rounded hover:bg-gray-700 duration-300" href="{{ route('projects.index') }}">
                All Projects
            </a>
        </div>

    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form action="{{ route('projects.update' , $project->id ) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('put')
                        <div>
                            <x-input-label for="title" :value="__('Title')" />
                            <x-text-input id="title" class="block mt-1 w-full" type="text" name="title" :value="old('title' , $project->title)" required autofocus autocomplete="title" />
                            <x-input-error :messages="$errors->get('title')" class="mt-2" />
                        </div>
                        <div class="mt-4">
                            <x-input-label for="image" :value="__('Image')" />
                            <x-text-input id="image" class="block mt-1 w-full" type="file" name="image" :value="old('image' , $project->image)" autocomplete="image" />
                            <x-input-error :messages="$errors->get('image')" class="mt-2" />
                        </div>
                        <div class="mt-4">
                            <x-input-label for="description" :value="__('Description')" />
                            <x-texteara id="description" class="block mt-1 w-full" type="text" name="description" required autofocus autocomplete="description" rows="5">{{ old('description',$project->description) }}</x-texteara>
                            <x-input-error :messages="$errors->get('description')" class="mt-2" />
                        </div>
                        <div class="mt-4">
                            <x-input-label for="link" :value="__('Link')" />
                            <x-text-input id="link" class="block mt-1 w-full" type="text" name="link" :value="old('link' , $project->link)" autocomplete="link" />
                            <x-input-error :messages="$errors->get('link')" class="mt-2" />
                        </div>
                        <button class="bg-gray-500 text-white mt-4 px-2 py-1 rounded hover:bg-gray-700 duration-300 " type="submit">Update</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>





