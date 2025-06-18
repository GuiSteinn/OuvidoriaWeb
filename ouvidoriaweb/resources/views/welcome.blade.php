{{-- filepath: resources/views/welcome.blade.php --}}
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ouvidoria Web</title>
    <link rel="stylesheet" href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gradient-to-br from-blue-50 to-blue-100 min-h-screen flex flex-col">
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
    <main class="flex-1 flex flex-col items-center justify-center">
        <div class="bg-white p-10 rounded shadow max-w-xl w-full text-center">
            <h1 class="text-4xl font-extrabold text-blue-700 mb-4">Bem-vindo à Ouvidoria Web</h1>
            <p class="text-gray-700 mb-6">Envie sua opinião de forma anônima ou autenticada.<br>
            Acesse o painel para gerenciar opiniões se for administrador.</p>
            <div class="flex flex-col sm:flex-row justify-center gap-4">
                <a href="{{ route('opinioes.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded transition">Enviar Opinião</a>
                @auth
                    <a href="{{ route('dashboard') }}" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-6 rounded transition">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-6 rounded transition">Entrar</a>
                @endauth
            </div>
        </div>
    </main>
</body>
</html>