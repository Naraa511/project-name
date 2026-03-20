<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

    @vite(['resources/css/app.css','resources/js/app.js'])
</head>

<body class="flex items-center justify-center min-h-screen bg-gradient-to-br from-slate-50 via-indigo-50 to-slate-100">

    <div >
        <div class="w-full max-w-6xl rounded-3xl overflow-hidden shadow-[0_20px_60px_-20px_rgba(15,23,42,0.35)] border border-white/60 bg-white/60 backdrop-blur-xl">
            <div class="grid md:grid-cols-2">

                {{-- LEFT: FORM --}}
                <div class="p-6 sm:p-10 lg:p-12">
                    <div class="max-w-md mx-auto">

                        <div class="mb-8">
                            <div class="inline-flex items-center gap-2 mb-4">
                                <span class="flex items-center justify-center w-10 h-10 rounded-2xl bg-indigo-600/10">
                                                                  <img
                                    src="{{ asset('muls_logo.png') }}"
                                    alt="MULS"
                                    class="object-contain w-10 h-10 sm:w-11 sm:h-11 shrink-0"
                                />
                                </span>
                                <span class="text-sm font-semibold text-slate-700">Хөдөө аж ахуйн их сургууль</span>
                            </div>

                            <h1 class="text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">
                                {{ __('Нэвтрэх') }}
                            </h1>
            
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


</body>
</html>