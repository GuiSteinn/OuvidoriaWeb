{{-- filepath: resources/views/opinioes/create.blade.php --}}
<x-app-layout>
    <div class="max-w-xl w-full mx-auto mt-8 bg-white p-8 rounded shadow">
        <h1 class="text-3xl font-extrabold text-blue-700 mb-6 text-center">Enviar Opinião</h1>
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-2 rounded mb-4 text-center">
                {{ session('success') }}
            </div>
        @endif
        <form method="POST" action="{{ route('opinioes.store') }}">
            @csrf
            <div class="mb-4">
                <label for="mensagem" class="block text-gray-700 font-semibold mb-2">Mensagem</label>
                <textarea name="mensagem" id="mensagem" rows="5" class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400" required>{{ old('mensagem') }}</textarea>
                @error('mensagem')
                    <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
                @enderror
            </div>
            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded transition">Enviar</button>
        </form>
    </div>
</x-app-layout>