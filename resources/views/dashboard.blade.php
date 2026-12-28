
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Restaurant Dashboard
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">

                <h3 class="text-lg mb-4">Welcome to Admin Panel</h3>

                <a href="{{ route('meals.index') }}"
                   class="inline-block bg-blue-600 text-white px-4 py-2 rounded">
                    Manage Meals
                </a>

                <a href="{{ route('categories.index') }}"
                   class="inline-block bg-green-600 text-white px-4 py-2 rounded">
                    Manage Categories
                </a>

            </div>
        </div>
    </div>
</x-app-layout>
