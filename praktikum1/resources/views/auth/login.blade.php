<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-blue-100 via-blue-200 to-blue-400">
        <div class="w-full max-w-md bg-white rounded-2xl shadow-xl p-8">
            
            <!-- Judul -->
            <h2 class="text-3xl font-bold text-center text-blue-600 mb-6">
                Selamat Datang 👋
            </h2>
            <p class="text-gray-500 text-center mb-8">
                Silakan login untuk melanjutkan
            </p>

            <!-- Session Status -->
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <!-- Form Login -->
            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- Email -->
                <div>
                    <x-input-label for="email" :value="__('Email')" class="text-gray-700 font-semibold"/>
                    <x-text-input id="email" class="block mt-1 w-full rounded-lg border-gray-300 focus:border-blue-400 focus:ring focus:ring-blue-200" 
                        type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
                    <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-500"/>
                </div>

                <!-- Password -->
                <div class="mt-4">
                    <x-input-label for="password" :value="__('Password')" class="text-gray-700 font-semibold"/>
                    <x-text-input id="password" class="block mt-1 w-full rounded-lg border-gray-300 focus:border-blue-400 focus:ring focus:ring-blue-200" 
                        type="password" name="password" required autocomplete="current-password" />
                    <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-500"/>
                </div>

                <!-- Remember Me -->
                <div class="flex items-center mt-4">
                    <input id="remember_me" type="checkbox" 
                           class="rounded border-gray-300 text-blue-500 shadow-sm focus:ring-blue-400" 
                           name="remember">
                    <label for="remember_me" class="ml-2 text-sm text-gray-600">
                        {{ __('Ingat saya') }}
                    </label>
                </div>

                <!-- Tombol -->
                <div class="flex items-center justify-between mt-6">
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" 
                           class="text-sm text-blue-500 hover:underline">
                            {{ __('Lupa password?') }}
                        </a>
                    @endif

                    <button type="submit" 
                        class="px-5 py-2 rounded-lg bg-gradient-to-r from-blue-500 to-blue-700 text-white font-semibold shadow-md hover:from-blue-600 hover:to-blue-800 transition">
                        {{ __('Login') }}
                    </button>
                </div>
            </form>

            <!-- Divider -->
            <div class="my-6 flex items-center">
                <hr class="flex-grow border-gray-300">
                <span class="mx-2 text-gray-400">atau</span>
                <hr class="flex-grow border-gray-300">
            </div>

            <!-- Tombol Register -->
            @if (Route::has('register'))
                <a href="{{ route('register') }}" 
                    class="block w-full text-center px-5 py-2 rounded-lg bg-white border border-blue-500 text-blue-600 font-semibold hover:bg-blue-50 transition">
                    {{ __('Daftar Akun Baru') }}
                </a>
            @endif

        </div>
    </div>
</x-guest-layout>
