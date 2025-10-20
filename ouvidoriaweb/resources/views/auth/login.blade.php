{{-- filepath: resources/views/auth/login.blade.php --}}
<x-guest-layout>
    <div class="flex min-h-screen items-center justify-center bg-gradient-to-br from-blue-50 to-blue-100 py-4">
        <div class="w-full max-w-md bg-white p-6 rounded shadow my-auto">
            <h1 class="text-2xl font-extrabold text-blue-700 mb-4 text-center">Entrar</h1>
            <!-- Session Status -->
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- Email Address -->
                <div class="mb-3">
                    <label for="email" class="block text-gray-700 font-semibold mb-1">E-mail</label>
                    <input id="email" class="w-full border rounded px-3 py-1.5 focus:outline-none focus:ring-2 focus:ring-blue-400" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" />
                    @error('email')
                        <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Password -->
                <div class="mb-3">
                    <label for="password" class="block text-gray-700 font-semibold mb-1">Senha</label>
                    <input id="password" class="w-full border rounded px-3 py-1.5 focus:outline-none focus:ring-2 focus:ring-blue-400" type="password" name="password" required autocomplete="current-password" />
                    @error('password')
                        <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Remember Me -->
                <div class="mb-2 flex items-center">
                    <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500" name="remember">
                    <label for="remember_me" class="ml-2 text-gray-600 text-sm">Lembrar-me</label>
                </div>

                <div class="flex items-center justify-between mb-3">
                    @if (Route::has('password.request'))
                        <a class="text-xs text-blue-600 hover:underline" href="{{ route('password.request') }}">
                            Esqueceu a senha?
                        </a>
                    @endif
                </div>

                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-1.5 px-4 rounded transition">
                    Entrar
                </button>
            </form>
            <div class="mt-4 text-center">
                <span class="text-gray-600 text-sm">Não tem conta?</span>
                <a href="{{ route('register') }}" class="text-blue-600 hover:underline font-semibold text-sm">Registrar</a>
            </div>
        </div>
    </div>
</x-guest-layout>