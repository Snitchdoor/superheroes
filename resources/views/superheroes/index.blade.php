<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Superhéroes</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-6xl mx-auto">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold text-gray-800">Registro de Superhéroes</h1>
            <a href="{{ route('superheroes.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                + Nuevo Superhéroe
            </a>
        </div>

        <div class="bg-white shadow-md rounded-lg overflow-hidden">
            <table class="min-w-full leading-normal">
                <thead>
                    <tr class="bg-gray-800 text-white">
                        <th class="px-5 py-3 border-b-2 text-left text-xs font-semibold uppercase tracking-wider">Foto</th>
                        <th class="px-5 py-3 border-b-2 text-left text-xs font-semibold uppercase tracking-wider">Nombre Real</th>
                        <th class="px-5 py-3 border-b-2 text-left text-xs font-semibold uppercase tracking-wider">Nombre de Héroe</th>
                        <th class="px-5 py-3 border-b-2 text-left text-xs font-semibold uppercase tracking-wider">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($superheroes as $hero)
                    <tr>
                        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                            <img src="{{ $hero->foto_url }}" alt="{{ $hero->nombre_superheroe }}" class="w-16 h-16 object-cover rounded-full shadow">
                        </td>
                        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                            <p class="text-gray-900 whitespace-no-wrap">{{ $hero->nombre_real }}</p>
                        </td>
                        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                            <span class="relative inline-block px-3 py-1 font-semibold text-green-900 leading-tight">
                                <span aria-hidden class="absolute inset-0 bg-green-200 opacity-50 rounded-full"></span>
                                <span class="relative">{{ $hero->nombre_superheroe }}</span>
                            </span>
                        </td>
                        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                            <div class="flex space-x-3">
                                <a href="{{ route('superheroes.show', $hero->id) }}" class="text-blue-600 hover:text-blue-900 font-bold">Ver</a>
                                <a href="{{ route('superheroes.edit', $hero->id) }}" class="text-yellow-600 hover:text-yellow-900 font-bold">Editar</a>
                                <form action="{{ route('superheroes.destroy', $hero->id) }}" method="POST" onsubmit="return confirm('¿Seguro que quieres eliminarlo?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900 font-bold">Borrar</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
