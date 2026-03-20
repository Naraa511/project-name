<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold">Add User</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="p-6 bg-white rounded-lg shadow-sm dark:bg-gray-800">
                <form method="POST" action="{{ route('users.store') }}" class="space-y-4">
                    @csrf

                    <div>
                        <label class="block mb-1 text-sm">Username</label>
                        <input name="username" value="{{ old('username') }}" class="w-full px-3 py-2 text-black border rounded">
                        @error('username') <div class="mt-1 text-sm text-red-500">{{ $message }}</div> @enderror
                    </div>

                    <div>
                        <label class="block mb-1 text-sm">Email</label>
                        <input name="email" value="{{ old('email') }}" class="w-full px-3 py-2 text-black border rounded">
                        @error('email') <div class="mt-1 text-sm text-red-500">{{ $message }}</div> @enderror
                    </div>

                    <div>
                        <label class="block mb-1 text-sm">Password</label>
                        <input type="password" name="password" class="w-full px-3 py-2 text-black border rounded">
                        @error('password') <div class="mt-1 text-sm text-red-500">{{ $message }}</div> @enderror
                    </div>

                    <div>
                        <label class="block mb-1 text-sm">Role</label>
                        <select name="role_id" class="w-full px-3 py-2 text-black border rounded">
                            @foreach($roles as $role)
                                <option value="{{ $role->id }}" @selected(old('role_id') == $role->id)>{{ $role->name }}</option>
                            @endforeach
                        </select>
                        @error('role_id') <div class="mt-1 text-sm text-red-500">{{ $message }}</div> @enderror
                    </div>

                    <div>
                        <label class="block mb-1 text-sm">Status</label>
                        <select name="status" class="w-full px-3 py-2 text-black border rounded">
                            @foreach(['active','inactive','suspended'] as $s)
                                <option value="{{ $s }}" @selected(old('status','active') == $s)>{{ $s }}</option>
                            @endforeach
                        </select>
                        @error('status') <div class="mt-1 text-sm text-red-500">{{ $message }}</div> @enderror
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label class="block mb-1 text-sm">School</label>
                            <select id="school_id" name="school_id" class="w-full px-3 py-2 text-black border rounded">
                                <option value="">-- none --</option>
                                @foreach($schools as $school)
                                    <option value="{{ $school->id }}" @selected(old('school_id') == $school->id)>
                                        {{ $school->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('school_id') <div class="mt-1 text-sm text-red-500">{{ $message }}</div> @enderror
                        </div>

                        <div>
                            <label class="block mb-1 text-sm">Department (optional)</label>
                            <select name="department_id" class="w-full px-3 py-2 text-black border rounded">
                                <option value="">-- none --</option>
                                @foreach($departments as $department)
                                    <option value="{{ $department->id }}" @selected(old('department_id') == $department->id)>{{ $department->name }}</option>
                                @endforeach
                            </select>
                            @error('department_id') <div class="mt-1 text-sm text-red-500">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="flex gap-2">
                        <button class="px-4 py-2 text-white bg-indigo-600 rounded">Save</button>
                        <a class="px-4 py-2 bg-gray-200 rounded" href="{{ route('users.index') }}">Back</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>