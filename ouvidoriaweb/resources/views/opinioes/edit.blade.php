{{-- filepath: resources/views/opinioes/edit.blade.php --}}
<x-app-layout>
    <div class="max-w-xl mx-auto mt-10 bg-white p-8 rounded shadow">
        <h1 class="text-2xl font-bold mb-6 text-blue-700">Editar Opinião</h1>
        <form method="POST" action="{{ route('opinioes.update', $opiniao) }}">
            @csrf
            @method('PUT')
            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-2">Mensagem Original</label>
                <textarea class="w-full border rounded px-3 py-2 bg-gray-100" disabled>{{ $opiniao->mensagem }}</textarea>
            </div>
            <div class="mb-4">
                <label for="status" class="block text-gray-700 font-semibold mb-2">Status</label>
                <select name="status" id="status" class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
                    <option value="pendente" @if($opiniao->status == 'pendente') selected @endif>Pendente</option>
                    <option value="visualizado" @if($opiniao->status == 'visualizado') selected @endif>Visualizado</option>
                    <option value="respondido" @if($opiniao->status == 'respondido') selected @endif>Respondido</option>
                </select>
            </div>
            <div class="mb-4">
                <label for="resposta" class="block text-gray-700 font-semibold mb-2">Resposta (opcional)</label>
                <textarea name="resposta" id="resposta" rows="4" class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">{{ old('resposta', $opiniao->resposta) }}</textarea>
            </div>
            <div class="flex space-x-2">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Salvar</button>
                <a href="{{ route('dashboard') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">Cancelar</a>
            </div>
        </form>
    </div>
</x-app-layout>