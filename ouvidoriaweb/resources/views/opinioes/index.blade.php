{{-- filepath: resources/views/opinioes/index.blade.php --}}
<x-app-layout>
    <div class="max-w-5xl mx-auto mt-10 bg-white p-8 rounded shadow">
        <h1 class="text-2xl font-bold mb-6 text-blue-700">Dashboard de Opiniões</h1>
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-2 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif
        <div class="overflow-x-auto">
            <table class="min-w-full bg-white border rounded">
                <thead>
                    <tr class="bg-blue-100 text-blue-900">
                        <th class="py-2 px-4 border-b">ID</th>
                        <th class="py-2 px-4 border-b">Mensagem</th>
                        <th class="py-2 px-4 border-b">Status</th>
                        <th class="py-2 px-4 border-b">Usuário</th>
                        <th class="py-2 px-4 border-b">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($opinioes as $opiniao)
                        <tr class="hover:bg-blue-50">
                            <td class="py-2 px-4 border-b">{{ $opiniao->id }}</td>
                            <td class="py-2 px-4 border-b">{{ Str::limit($opiniao->mensagem, 50) }}</td>
                            <td class="py-2 px-4 border-b">
                                <span class="@if($opiniao->status=='pendente') text-yellow-600 @elseif($opiniao->status=='visualizado') text-blue-600 @else text-green-600 @endif font-semibold">
                                    {{ ucfirst($opiniao->status) }}
                                </span>
                            </td>
                            <td class="py-2 px-4 border-b">{{ $opiniao->user ? $opiniao->user->name : 'Anônimo' }}</td>
                            <td class="py-2 px-4 border-b space-x-2">
                                <a href="{{ route('opinioes.show', $opiniao) }}" class="inline-block px-3 py-1 bg-blue-500 text-white rounded hover:bg-blue-600 text-sm">Ver</a>
                                <a href="{{ route('opinioes.edit', $opiniao) }}" class="inline-block px-3 py-1 bg-yellow-400 text-white rounded hover:bg-yellow-500 text-sm">Editar</a>
                                <form action="{{ route('opinioes.destroy', $opiniao) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="inline-block px-3 py-1 bg-red-500 text-white rounded hover:bg-red-600 text-sm" onclick="return confirm('Tem certeza?')">Excluir</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-4">
            {{ $opinioes->links() }}
        </div>
    </div>
</x-app-layout>