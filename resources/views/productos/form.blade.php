@if ($errors->any())
    <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-800 rounded">
        <p class="font-semibold mb-2">Corrige los siguientes errores:</p>
        <ul class="list-disc ml-5">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
        <label class="block text-sm font-medium text-gray-700">Código</label>
        <input type="text" name="codigo" value="{{ old('codigo', $producto->codigo ?? '') }}" class="mt-1 w-full border-gray-300 rounded">
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700">Nombre</label>
        <input type="text" name="nombre" value="{{ old('nombre', $producto->nombre ?? '') }}" class="mt-1 w-full border-gray-300 rounded">
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700">Categoría</label>
        <input type="text" name="categoria" value="{{ old('categoria', $producto->categoria ?? '') }}" class="mt-1 w-full border-gray-300 rounded">
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700">Precio (S/)</label>
        <input type="text" name="precio" value="{{ old('precio', $producto->precio ?? '') }}" class="mt-1 w-full border-gray-300 rounded">
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700">Stock</label>
        <input type="text" name="stock" value="{{ old('stock', $producto->stock ?? '') }}" class="mt-1 w-full border-gray-300 rounded">
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700">Estado</label>
        <select name="estado" class="mt-1 w-full border-gray-300 rounded">
            <option value="1" @selected(old('estado', $producto->estado ?? 1) == 1)>Activo</option>
            <option value="0" @selected(old('estado', $producto->estado ?? 1) == 0)>Inactivo</option>
        </select>
    </div>
</div>

<div class="mt-6">
    <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">Guardar</button>
    <a href="{{ route('productos.index') }}" class="ml-2 px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">Cancelar</a>
</div>