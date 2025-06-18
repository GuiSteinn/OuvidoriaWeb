{{-- filepath: resources/views/opinioes/show.blade.php --}}
<x-app-layout>
    <div class="max-w-xl mx-auto mt-10 bg-white p-8 rounded shadow">
        <h1 class="text-2xl font-bold mb-6 text-blue-700">Detalhes da Opinião</h1>
        <div class="mb-4">
            <span class="font-semibold text-gray-700">ID:</span>
            <span>{{ $opiniao->id }}</span>
        </div>
        <div class="mb-4">
            <span class="font-semibold text-gray-700">Mensagem:</span>
            <div class="bg-gray-100 rounded p-3 mt-1">{{ $opiniao->mensagem }}</div>
        </div>
        <div class="mb-4">
            <span class="font-semibold text-gray-700">Status:</span>
            <span class="@if($opiniao->status=='pendente') text-yellow-600 @elseif($opiniao->status=='visualizado') text-blue-600 @else text-green-600 @endif font-semibold">
                {{ ucfirst($opiniao->status) }}
            </span>
        </div>
        <div class="mb-4">
            <span class="font-semibold text-gray-700">Usuário:</span>
            <span>{{ $opiniao->user ? $opiniao->user->name : 'Anônimo' }}</span>
        </div>
        @if($opiniao->resposta)
            <div class="mb-4">
                <span class="font-semibold text-gray-700">Resposta:</span>
                <div class="bg-green-50 rounded p-3 mt-1 text-green-800">{{ $opiniao->resposta }}</div>
            </div>
        @endif
        <a href="{{ route('dashboard') }}" class="inline-block bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">Voltar</a>
    </div>
</x-app-layout>