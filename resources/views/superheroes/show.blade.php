<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalle del Superhéroe</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-3xl mx-auto bg-white shadow-2xl rounded-2xl overflow-hidden">
        <div class="md:flex">
            <div class="md:shrink-0">
                <img class="h-full w-full object-cover md:w-64" src="{{ $superhero->foto_url }}" alt="{{ $superhero->nombre_superheroe }}">
            </div>
            <div class="p-8">
                <div class="uppercase tracking-wide text-sm text-indigo-500 font-semibold">{{ $superhero->nombre_real }}</div>
                <h1 class="block mt-1 text-3xl leading-tight font-bold text-black">{{ $superhero->nombre_superheroe }}</h1>
                <p class="mt-4 text-gray-600 leading-relaxed">{{ $superhero->informacion_adicional }}</p>

                <div class="mt-8 flex space-x-4">
                    <a href="{{ route('superheroes.index') }}" class="bg-gray-800 text-white px-6 py-2 rounded-lg font-medium hover:bg-gray-700 transition">Volver</a>
                    <a href="{{ route('superheroes.edit', $superhero->id) }}" class="border border-yellow-500 text-yellow-600 px-6 py-2 rounded-lg font-medium hover:bg-yellow-50 transition">Editar</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
