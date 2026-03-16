<?php

namespace App\Http\Controllers;

use App\Models\Superhero;
use Illuminate\Http\Request;

class SuperheroController extends Controller
{
    // Mostrar lista de superhéroes
    public function index()
    {
        $superheroes = Superhero::all();
        return view('superheroes.index', compact('superheroes'));
    }

    // Formulario para crear
    public function create()
    {
        return view('superheroes.create');
    }

    // Guardar en la base de datos
    public function store(Request $request)
    {
        $request->validate([
            'nombre_real' => 'required',
            'nombre_superheroe' => 'required',
            'foto_url' => 'required|url',
            'informacion_adicional' => 'required',
        ]);

        Superhero::create($request->all());
        return redirect()->route('superheroes.index');
    }

    // Ver un solo registro
    public function show(Superhero $superhero)
    {
        return view('superheroes.show', compact('superhero'));
    }

    // Formulario para editar
    public function edit(Superhero $superhero)
    {
        return view('superheroes.edit', compact('superhero'));
    }

    // Actualizar registro
    public function update(Request $request, Superhero $superhero)
    {
        $superhero->update($request->all());
        return redirect()->route('superheroes.index');
    }

    // Eliminar
    public function destroy(Superhero $superhero)
    {
        $superhero->delete();
        return redirect()->route('superheroes.index');
    }
}
