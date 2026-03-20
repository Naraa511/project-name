<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

    @vite(['resources/css/app.css','resources/js/app.js'])
</head>

<body class="flex items-center justify-center min-h-screen bg-gradient-to-br from-slate-50 via-indigo-50 to-slate-100">

<div class="w-full max-w-md p-8 bg-white shadow-xl rounded-2xl">

    <div class="flex justify-center mb-6">
        <img src="/logo.png" class="h-10">
    </div>

    <h2 class="mb-6 text-2xl font-bold text-center text-gray-800">
        Sign in
    </h2>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email"
                class="block w-full mt-1 rounded-lg"
                type="email"
                name="email"
                :value="old('email')"
                required autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password"
                class="block w-full mt-1 rounded-lg"
                type="password"
                name="password"
                required />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember -->
        <div class="flex items-center justify-between mt-4">
            <label class="flex items-center">
                <input type="checkbox" name="remember"
                    class="text-indigo-600 border-gray-300 rounded">
                <span class="ml-2 text-sm text-gray-600">Remember me</span>
            </label>

            @if (Route::has('password.request'))
            <a href="{{ route('password.request') }}"
               class="text-sm text-indigo-600 hover:underline">
                Forgot password?
            </a>
            @endif
        </div>

        <!-- Button -->
        <button
            class="w-full mt-6 bg-indigo-600 hover:bg-indigo-700 text-white py-2.5 rounded-lg font-semibold">
            Log in
        </button>

    </form>
</div>

</body>
</html>