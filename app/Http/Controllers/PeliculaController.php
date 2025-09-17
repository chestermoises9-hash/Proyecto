<?php

namespace App\Http\Controllers;

use App\Models\Pelicula;
use Illuminate\Http\Request;

class PeliculaController extends Controller
{
    public function __construct()
    {
        // Solo admin puede crear, editar y borrar
        $this->middleware(function ($request, $next) {
            $restrictedRoutes = ['peliculas.create', 'peliculas.store', 'peliculas.edit', 'peliculas.update', 'peliculas.destroy'];

            if (in_array($request->route()->getName(), $restrictedRoutes)) {
                if (session('role') !== 'admin') {
                    return redirect()->route('peliculas.index')->with('error', 'No tienes permisos para esta acción');
                }
            }

            return $next($request);
        });
    }

    public function index()
    {
        $peliculas = Pelicula::all();
        return view('peliculas.index', compact('peliculas'));
    }

    public function create()
    {
        return view('peliculas.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string',
            'genero' => 'required|string',
            'anio' => 'required|integer',
            'portada' => 'nullable|image|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('portada')) {
            $data['portada'] = $request->file('portada')->store('portadas', 'public');
        }

        Pelicula::create($data);

        return redirect()->route('peliculas.index')->with('success', 'Película agregada correctamente');
    }

    public function edit($id)
    {
        $pelicula = Pelicula::findOrFail($id);
        return view('peliculas.edit', compact('pelicula'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nombre' => 'required|string',
            'genero' => 'required|string',
            'anio' => 'required|integer',
            'portada' => 'nullable|image|max:2048',
        ]);

        $pelicula = Pelicula::findOrFail($id);
        $data = $request->all();

        if ($request->hasFile('portada')) {
            $data['portada'] = $request->file('portada')->store('portadas', 'public');
        }

        $pelicula->update($data);

        return redirect()->route('peliculas.index')->with('success', 'Película actualizada correctamente');
    }

    public function destroy($id)
    {
        $pelicula = Pelicula::findOrFail($id);
        $pelicula->delete();
        return redirect()->route('peliculas.index')->with('success', 'Película eliminada correctamente');
    }
}
