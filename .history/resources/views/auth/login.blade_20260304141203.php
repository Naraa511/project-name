<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

    @vite(['resources/css/app.css','resources/js/app.js'])
</head>

<body class="flex items-center justify-center min-h-screen bg-gradient-to-br from-slate-50 via-indigo-50 to-slate-100">

<x-guest-layout>
    <div class="flex items-center justify-center min-h-screen p-4 bg-gradient-to-br from-slate-50 via-indigo-50 to-slate-100">
        <div class="w-full max-w-6xl rounded-3xl overflow-hidden shadow-[0_20px_60px_-20px_rgba(15,23,42,0.35)] border border-white/60 bg-white/60 backdrop-blur-xl">
            <div class="grid md:grid-cols-2">

                {{-- LEFT: FORM --}}
                <div class="p-6 sm:p-10 lg:p-12">
                    <div class="max-w-md mx-auto">

                        <div class="mb-8">
                            <div class="inline-flex items-center gap-2 mb-4">
                                <span class="flex items-center justify-center w-10 h-10 rounded-2xl bg-indigo-600/10">
                                    <span class="w-4 h-4 bg-indigo-600 rounded-full"></span>
                                </span>
                                <span class="text-sm font-semibold text-slate-700">{{ config('app.name', 'University Portal') }}</span>
                            </div>

                            <h1 class="text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">
                                {{ __('Sign in') }}
                            </h1>
                            <p class="text-[15px] mt-3 text-slate-600">
                                {{ __("Don't have an account?") }}
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="ml-1 font-semibold text-indigo-600 hover:underline whitespace-nowrap">
                                        {{ __('Register here') }}
                                    </a>
                                @endif
                            </p>
                        </div>

                        <!-- Session Status -->
                        <x-auth-session-status class="mb-4" :status="session('status')" />

                        <form method="POST" action="{{ route('login') }}" class="space-y-6">
                            @csrf

                            {{-- EMAIL --}}
                            <div>
                                <x-input-label for="email" :value="__('Email')" class="text-[13px] font-semibold text-slate-900" />

                                <div class="relative mt-2">
                                    <x-text-input
                                        id="email"
                                        class="block w-full rounded-xl border-slate-200 bg-white/70 px-4 py-3.5 pr-11 text-sm text-slate-900
                                               focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/15"
                                        type="email"
                                        name="email"
                                        :value="old('email')"
                                        required
                                        autofocus
                                        autocomplete="username"
                                        placeholder="Enter email"
                                    />
                                    <span class="absolute -translate-y-1/2 pointer-events-none right-3 top-1/2 text-slate-400">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M4 4h16v16H4z" opacity=".12"></path>
                                            <path d="M4 8l8 5 8-5"></path>
                                            <path d="M4 8v12h16V8"></path>
                                        </svg>
                                    </span>
                                </div>

                                <x-input-error :messages="$errors->get('email')" class="mt-2" />
                            </div>

                            {{-- PASSWORD --}}
                            <div>
                                <x-input-label for="password" :value="__('Password')" class="text-[13px] font-semibold text-slate-900" />

                                <div class="relative mt-2">
                                    <x-text-input
                                        id="password"
                                        class="block w-full rounded-xl border-slate-200 bg-white/70 px-4 py-3.5 pr-11 text-sm text-slate-900
                                               focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/15"
                                        type="password"
                                        name="password"
                                        required
                                        autocomplete="current-password"
                                        placeholder="Enter password"
                                    />
                                    <span class="absolute -translate-y-1/2 pointer-events-none right-3 top-1/2 text-slate-400">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7S2 12 2 12z"></path>
                                            <circle cx="12" cy="12" r="3"></circle>
                                        </svg>
                                    </span>
                                </div>

                                <x-input-error :messages="$errors->get('password')" class="mt-2" />
                            </div>

                            {{-- REMEMBER + FORGOT --}}
                            <div class="flex flex-wrap items-center justify-between gap-4">
                                <label for="remember_me" class="inline-flex items-center">
                                    <input
                                        id="remember_me"
                                        type="checkbox"
                                        name="remember"
                                        class="w-4 h-4 text-indigo-600 rounded border-slate-300 focus:ring-indigo-500"
                                    >
                                    <span class="text-sm ms-2 text-slate-700">{{ __('Remember me') }}</span>
                                </label>

                                @if (Route::has('password.request'))
                                    <a class="text-sm font-semibold text-indigo-600 hover:underline" href="{{ route('password.request') }}">
                                        {{ __('Forgot your password?') }}
                                    </a>
                                @endif
                            </div>

                            {{-- SUBMIT --}}
                            <div class="pt-2">
                                <button
                                    type="submit"
                                    class="w-full rounded-xl bg-indigo-600 text-white font-semibold py-3.5 transition
                                           hover:bg-indigo-700 focus:outline-none focus:ring-4 focus:ring-indigo-500/25
                                           shadow-[0_10px_30px_-12px_rgba(79,70,229,0.65)]"
                                >
                                    {{ __('Sign in') }}
                                </button>
                            </div>

                            {{-- OPTIONAL: divider (remove if you don't need) --}}
                            <div class="flex items-center gap-4 my-2">
                                <hr class="w-full border-slate-200" />
                                <p class="text-sm text-slate-500">{{ __('or') }}</p>
                                <hr class="w-full border-slate-200" />
                            </div>

                            {{-- OPTIONAL: social icons (UI only) --}}
                            <div class="flex justify-center gap-3">
                                <button type="button" class="w-12 h-12 transition bg-white border shadow-sm rounded-xl border-slate-200 hover:bg-slate-50" aria-label="Google">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 mx-auto" viewBox="0 0 512 512">
                                        <path fill="#fbbd00" d="M120 256c0-25.367 6.989-49.13 19.131-69.477v-86.308H52.823C18.568 144.703 0 198.922 0 256s18.568 111.297 52.823 155.785h86.308v-86.308C126.989 305.13 120 281.367 120 256z"/>
                                        <path fill="#0f9d58" d="m256 392-60 60 60 60c57.079 0 111.297-18.568 155.785-52.823v-86.216h-86.216C305.044 385.147 281.181 392 256 392z"/>
                                        <path fill="#3c79e6" d="M512 256a258.24 258.24 0 0 0-4.192-46.377l-2.251-12.299H256v120h121.452a135.385 135.385 0 0 1-51.884 55.638l86.216 86.216a260.085 260.085 0 0 0 25.235-22.158C485.371 388.667 512 324.38 512 256z"/>
                                        <path fill="#eb4132" d="M256 120V0C187.62 0 123.333 26.629 74.98 74.98a259.849 259.849 0 0 0-22.158 25.235l86.308 86.308C162.883 146.72 206.376 120 256 120z"/>
                                    </svg>
                                </button>

                                <button type="button" class="w-12 h-12 transition bg-white border shadow-sm rounded-xl border-slate-200 hover:bg-slate-50" aria-label="Apple">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 mx-auto text-black" viewBox="0 0 22.773 22.773" fill="currentColor">
                                        <path d="M15.769 0h.162c.13 1.606-.483 2.806-1.228 3.675-.731.863-1.732 1.7-3.351 1.573-.108-1.583.506-2.694 1.25-3.561C13.292.879 14.557.16 15.769 0zm4.901 16.716v.045c-.455 1.378-1.104 2.559-1.896 3.655-.723.995-1.609 2.334-3.191 2.334-1.367 0-2.275-.879-3.676-.903-1.482-.024-2.297.735-3.652.926h-.462c-.995-.144-1.798-.932-2.383-1.642-1.725-2.098-3.058-4.808-3.306-8.276v-1.019c.105-2.482 1.311-4.5 2.914-5.478.846-.52 2.009-.963 3.304-.765.555.086 1.122.276 1.619.464.471.181 1.06.502 1.618.485.378-.011.754-.208 1.135-.347 1.116-.403 2.21-.865 3.652-.648 1.733.262 2.963 1.032 3.723 2.22-1.466.933-2.625 2.339-2.427 4.74.176 2.181 1.444 3.457 3.028 4.209z"/>
                                    </svg>
                                </button>

                                <button type="button" class="w-12 h-12 transition bg-white border shadow-sm rounded-xl border-slate-200 hover:bg-slate-50" aria-label="Facebook">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 mx-auto" viewBox="0 0 167.657 167.657" fill="#1877F2">
                                        <path d="M83.829.349C37.532.349 0 37.881 0 84.178c0 41.523 30.222 75.911 69.848 82.57v-65.081H49.626v-23.42h20.222V60.978c0-20.037 12.238-30.956 30.115-30.956 8.562 0 15.92.638 18.056.919v20.944l-12.399.006c-9.72 0-11.594 4.618-11.594 11.397v14.947h23.193l-3.025 23.42H94.026v65.653c41.476-5.048 73.631-40.312 73.631-83.154 0-46.273-37.532-83.805-83.828-83.805z"/>
                                    </svg>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                {{-- RIGHT: IMAGE / INFO --}}
                <div class="relative items-stretch hidden md:flex">
                    <div class="absolute inset-0 bg-gradient-to-br from-[#000842] via-[#0b1b6a] to-[#000842]"></div>

                    <div class="relative flex items-center justify-center w-full p-10">
                        <div class="absolute inset-0 opacity-20"
                             style="background-image: radial-gradient(circle at 20% 20%, rgba(255,255,255,.35) 0, transparent 40%),
                                                    radial-gradient(circle at 80% 60%, rgba(255,255,255,.25) 0, transparent 45%);">
                        </div>

                        <div class="relative max-w-sm text-white">
                            <h2 class="text-3xl font-bold leading-tight">Welcome back!</h2>
                            <p class="mt-3 text-sm leading-relaxed text-white/80">
                                Sign in to manage your programs, departments and students in one place.
                            </p>

                            <div class="p-4 mt-8 overflow-hidden border rounded-2xl border-white/15 bg-white/5">
                                <img src="https://readymadeui.com/signin-image.webp" class="object-contain w-full aspect-square" alt="login-image" />
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-guest-layout>

</body>
</html>