<x-app-layout>
    <x-slot name="header">
        <div class="flex item-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Languages') }}
            </h2>


            <a class="bg-gray-500 text-white px-2 py-1 rounded hover:bg-gray-700 duration-300" href="{{ route('languages.create') }}">
                Add New Language
            </a>
        </div>

    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

<div class="relative overflow-x-auto bg-neutral-primary-soft shadow-xs rounded-base border border-default">
    <table class="w-full text-sm text-left rtl:text-right text-body">
        <thead class="uppercase bg-gray-50 dark:bg-gray -200 text-black font-bold dark:text-gray-700">

            <tr>
                <th scope="col" class="px-6 py-3 font-medium">
                    ID
                </th>
                <th scope="col" class="px-6 py-3 font-medium">
                    Title
                </th>
                <th scope="col" class="px-6 py-3 font-medium">
                    Actions
                </th>
            </tr>
        </thead>
        <tbody>
            @foreach ($languages as $language)
            <tr class="bg-neutral-primary border-b border-default">
                <th scope="row" class="px-6 py-4 font-medium text-heading whitespace-nowrap">
                    {{ $language->id }}
                </th>
                <td class="px-6 py-4">
                    {{ $language->title }}
                </td>
                <td class="px-6 py-4">
                    <a class="bg-gray-500 text-white px-2 py-1 rounded hover:bg-gray-700 duration-300" href="{{ route('languages.edit', $language->id) }}">Edit</a>
                    <form class="inline" action="{{ route('languages.destroy',$language->id) }}" method="POST">
                        @csrf
                        @method('delete')
                        <button onclick="return confirm('Are You Sure ?!')" class="bg-red-500 text-white px-2 py-0.5 rounded hover:bg-gray-700 duration-300">
                             Delete
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>







