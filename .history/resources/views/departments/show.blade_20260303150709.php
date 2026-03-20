<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-200">Department</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="p-6 bg-white rounded-lg shadow-sm dark:bg-gray-800">
                <div class="text-gray-900 dark:text-gray-100">
                    <div><b>Name:</b> {{ $department->name }}</div>
                    <div class="mt-2"><b>School:</b> {{ $department->school?->name }}</div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>