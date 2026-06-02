<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Materiais de Construção') }} 
        </h2>
    </x-slot>
 
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="mb-6">
                <a href="{{ route('materiais.create') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                    😍 Adicione um novo Material
                </a>
            </div>

            @forelse($materiais as $material)
                <div class="mb-6 bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        
                        @if($material->image)
                            <img src="{{ asset('storage/' . $material->image) }}" alt="{{ $material->title }}" class="w-full max-h-96 object-cover rounded-lg mb-4">
                        @else
                            <div class="w-full h-48 bg-gray-200 rounded-lg mb-4 flex items-center justify-center">
                                <span class="text-gray-500">Sem imagem cadastrada</span>
                            </div>
                        @endif

                        <div class="bg-gradient-to-r from-blue-500 to-purple-600 relative overflow-hidden flex items-end justify-between p-4 rounded-lg mb-4">
                            <h3 class="text-3xl font-bold text-white relative z-10">
                                {{ $material->title }}
                            </h3>

                            <div class="flex gap-2 relative z-10">
                                <a href="{{ route('materiais.edit', $material) }}" class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white font-semibold rounded-lg text-sm transition-colors">
                                    Editar
                                </a>
                                <form method="POST" action="{{ route('materiais.destroy', ['material' => $material->id]) }}" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Tem certeza?')" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white font-semibold rounded-lg text-sm transition-colors">
                                        Deletar
                                    </button>
                                </form>
                            </div>
                        </div>

                        <div class="mb-3 flex flex-wrap gap-2">
                            <span class="inline-block px-3 py-1 text-xs font-semibold text-white bg-blue-600 rounded-full">
                                @foreach ($categorias as $categoria)
                                    @if($categoria->id == $material->categoria_id)
                                        Categoria: {{ $categoria->name }}
                                    @endif
                                @endforeach
                            </span>

                            @if($material->cor)
                                <span class="inline-block px-3 py-1 text-xs font-semibold text-gray-700 bg-gray-200 rounded-full">
                                    Cor: {{ $material->cor }}
                                </span>
                            @endif

                            @if($material->tamanho)
                                <span class="inline-block px-3 py-1 text-xs font-semibold text-gray-700 bg-gray-200 rounded-full">
                                    Dimensões: {{ $material->tamanho }}
                                </span>
                            @endif

                            @if(($material->estoque ?? 0) < 5)
                                <span class="inline-block px-3 py-1 text-xs font-bold text-red-700 bg-red-100 rounded-full animate-pulse border border-red-300">
                                    ⚠️ Estoque Baixo: {{ $material->estoque ?? 0 }} un.
                                </span>
                            @else
                                <span class="inline-block px-3 py-1 text-xs font-semibold text-green-700 bg-green-100 rounded-full border border-green-300">
                                    Estoque: {{ $material->estoque }} un.
                                </span>
                            @endif
                        </div>

                        <p class="text-lg text-gray-700 mb-4">
                            <strong>Uso indicado:</strong> {{ $material->text }}
                        </p>

                    </div>
                </div>
            @empty
                <div class="bg-white p-6 rounded-lg text-center text-gray-500 shadow-sm">
                    Nenhum material encontrado.
                </div>
            @endforelse

        </div>
    </div>
</x-app-layout>