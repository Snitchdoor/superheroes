<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar Superhéroe</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-2xl mx-auto bg-white shadow-lg rounded-lg p-8">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Registrar Nuevo Superhéroe</h1>
            <p class="text-gray-600">Completa los campos para añadirlo a la base de datos.</p>
        </div>

        <form action="{{ route('superheroes.store') }}" method="POST">
            @csrf

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Nombre Real:</label>
                <input type="text" name="nombre_real" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Ej: Bruce Wayne" required>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Nombre de Superhéroe:</label>
                <input type="text" name="nombre_superheroe" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Ej: Batman" required>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">URL de la Foto:</label>
                <input type="url" name="foto_url" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="https://ejemplo.com/foto.jpg" required>
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-bold mb-2">Información Adicional:</label>
                <textarea name="informacion_adicional" rows="4" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Describe sus poderes o historia..." required></textarea>
            </div>

            <div class="flex items-center justify-between">
                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-6 rounded focus:outline-none shadow-md">
                    Guardar Superhéroe
                </button>
                <a href="{{ route('superheroes.index') }}" class="text-blue-600 hover:text-blue-800 font-semibold">
                    Volver a la lista
                </a>
            </div>
        </form>
    </div>
</body>
</html>
