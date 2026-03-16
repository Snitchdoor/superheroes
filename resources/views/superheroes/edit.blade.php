<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Superhéroe</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-2xl mx-auto bg-white shadow-lg rounded-lg p-8">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Editar Superhéroe</h1>
            <p class="text-gray-600">Modifica la información de: <span class="font-bold text-blue-600">{{ $superhero->nombre_superheroe }}</span></p>
        </div>

        <form action="{{ route('superheroes.update', $superhero->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Nombre Real:</label>
                <input type="text" name="nombre_real" value="{{ $superhero->nombre_real }}" class="shadow border rounded w-full py-2 px-3 text-gray-700 focus:ring-2 focus:ring-blue-500 outline-none" required>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Nombre de Superhéroe:</label>
                <input type="text" name="nombre_superheroe" value="{{ $superhero->nombre_superheroe }}" class="shadow border rounded w-full py-2 px-3 text-gray-700 focus:ring-2 focus:ring-blue-500 outline-none" required>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">URL de la Foto:</label>
                <input type="url" name="foto_url" value="{{ $superhero->foto_url }}" class="shadow border rounded w-full py-2 px-3 text-gray-700 focus:ring-2 focus:ring-blue-500 outline-none" required>
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-bold mb-2">Información Adicional:</label>
                <textarea name="informacion_adicional" rows="4" class="shadow border rounded w-full py-2 px-3 text-gray-700 focus:ring-2 focus:ring-blue-500 outline-none" required>{{ $superhero->informacion_adicional }}</textarea>
            </div>

            <div class="flex items-center justify-between">
                <button type="submit" class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 px-6 rounded shadow-md transition duration-200">
                    Actualizar Superhéroe
                </button>
                <a href="{{ route('superheroes.index') }}" class="text-blue-600 hover:text-blue-800 font-semibold">
                    Cancelar
                </a>
            </div>
        </form>
    </div>
</body>
</html>
