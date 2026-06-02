<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Editar Material') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <form method="POST" action="{{ route('materiais.update', ['material' => $material->id]) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label for="title" class="block text-sm font-medium text-gray-700">Nome:</label>
                            <input type="text" name="title" id="title" value="{{ $material->title }}" required class="mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"> 
                        </div>

                        <div class="mb-4">
                            <label for="cor" class="block text-sm font-medium text-gray-700">Cor:</label>
                            <input type="text" name="cor" id="cor" value="{{ $material->cor }}" class="mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"> 
                        </div>

                        <div class="mb-4">
                            <label for="tamanho" class="block text-sm font-medium text-gray-700">Tamanho:</label>
                            <input type="text" name="tamanho" id="tamanho" value="{{ $material->tamanho }}" class="mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"> 
                        </div>

                        <div class="mb-4">
    <div class="mt-2 mb-2">
        <label for="estoque" class="block text-sm font-medium text-gray-700">Quantidade em Estoque:</label>
    </div>
    <input type="number" name="estoque" id="estoque" value="{{ $material->estoque }}" min="0" required
           class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
</div>

                        <div class="mb-4">
                            <label for="text" class="block text-sm font-medium text-gray-700">Para qual fim será utilizado:</label>
                            <textarea name="text" id="text" required class="mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ $material->text }}</textarea>
                        </div>

                        <div class="mb-4">
                            <label for="image" class="block text-sm font-medium text-gray-700">Imagem do Material:</label>

                            @if($material->image)
                                <div class="mb-4 mt-2">
                                    <p class="text-sm text-gray-600 mb-2">Imagem atual:</p>
                                    <img src="{{ asset('storage/' . $material->image) }}" alt="{{ $material->title }}" class="max-h-40 rounded-lg">
                                </div>
                            @endif

                            <div class="mt-1 flex items-center">
                                <input type="file" name="image" id="image" accept="image/*" class="block w-full text-sm text-gray-500
                                    file:mr-4 file:py-2 file:px-4
                                    file:rounded-md file:border-0
                                    file:text-sm file:font-semibold
                                    file:bg-blue-50 file:text-blue-700
                                    hover:file:bg-blue-100"> 
                            </div>
                            <p class="mt-1 text-sm text-gray-500">PNG, JPG, GIF até 2MB (deixe em branco para não alterar)</p>
                            
                            <img id="preview" class="mt-4 max-h-64 rounded-lg" style="display:none;" alt="Preview">
                        </div>

                        <div class="mb-6">
                            <label for="categoria_id" class="block text-sm font-medium text-gray-700">Categorias:</label>
                            <select id="categoria_id" name="categoria_id" required class="mt-1 w-full rounded-md bg-white py-1.5 pr-8 pl-3 text-base text-gray-900 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                @foreach($categorias as $categoria)
                                    <option value="{{$categoria->id}}" @selected($categoria->id === $material->categoria_id)>{{$categoria->name}}</option>
                                @endforeach
                            </select>                            
                        </div>

                        <div>
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                                Salvar Alterações
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>

    <script>
        const fileInput = document.getElementById('image');
        const preview = document.getElementById('preview');

        fileInput.addEventListener('change', function(event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                };
                reader.readAsDataURL(file);
            }
        });
    </script>
</x-app-layout>