<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>


@auth
    <div>
        You're logged in as {{ auth()->user()->name }}
    </div>

    @if(auth()->user()->role->name === 'admin')
        <a href="{{ route('schools.index') }}"
           class="inline-flex items-center px-4 py-2 text-white bg-indigo-600 rounded-md">
            Manage Schools
        </a>
    @endif
@endauth
</x-app-layout>
