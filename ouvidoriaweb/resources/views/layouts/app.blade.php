{{-- filepath: resources/views/layouts/app.blade.php --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ouvidoria Web</title>
    <link rel="stylesheet" href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gradient-to-br from-blue-50 to-blue-100 min-h-screen font-sans antialiased">
    <!-- NAVBAR -->
    <nav class="bg-blue-700 shadow-lg w-full">
        <div class="max-w-7xl mx-auto flex justify-between items-center px-6 py-4">
            <a href="{{ url('/') }}" class="text-2xl font-extrabold text-white tracking-wide">Ouvidoria Web</a>
            <div class="flex items-center space-x-4">
                <a href="{{ route('opinioes.create') }}" class="text-white font-semibold hover:text-blue-200 transition">Enviar Opinião</a>
                @auth
                    <a href="{{ route('dashboard') }}" class="text-white font-semibold hover:text-blue-200 transition">Dashboard</a>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="ml-2 bg-white text-blue-700 font-bold px-4 py-2 rounded hover:bg-blue-100 transition">Sair</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-white font-semibold hover:text-blue-200 transition">Entrar</a>
                    <a href="{{ route('register') }}" class="ml-2 bg-white text-blue-700 font-bold px-4 py-2 rounded hover:bg-blue-100 transition">Registrar</a>
                @endauth
            </div>
        </div>
    </nav>
    <!-- CONTEÚDO -->
    <main class="flex flex-col items-center pt-12">
        {{ $slot }}
    </main>
</body>
</html>