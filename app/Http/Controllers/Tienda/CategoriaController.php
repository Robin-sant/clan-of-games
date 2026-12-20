<?php

namespace App\Http\Controllers\Tienda;

use App\Http\Controllers\Controller;
use App\Models\Tienda\Categoria;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoriaController extends Controller
{
    // Listar categorías
    public function index()
    {
        $categorias = Categoria::withCount('productos')
            ->orderBy('nombre')
            ->paginate(15);

        return view('tienda.categorias.index', compact('categorias'));
    }

    // Formulario de registro
    public function create()
    {
        return view('tienda.categorias.create');
    }

    // Guardar categoría
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => ['required', 'string', 'max:100', 'unique:tienda_categorias,nombre'],
            'descripcion' => ['nullable', 'string'],
        ]);

        $validated['activo'] = true;

        Categoria::create($validated);

        return redirect()
            ->route('tienda.categorias.index')
            ->with('success', 'Categoría registrada correctamente.');
    }

    // Formulario de edición
    public function edit(Categoria $categoria)
    {
        return view('tienda.categorias.edit', compact('categoria'));
    }

    // Actualizar categoría
    public function update(Request $request, Categoria $categoria)
    {
        $validated = $request->validate([
            'nombre' => [
                'required',
                'string',
                'max:100',
                Rule::unique('tienda_categorias', 'nombre')->ignore($categoria->id),
            ],
            'descripcion' => ['nullable', 'string'],
        ]);

        $categoria->update($validated);

        return redirect()
            ->route('tienda.categorias.index')
            ->with('success', 'Categoría actualizada correctamente.');
    }

    // Activar o desactivar categoría
    public function toggleStatus(Categoria $categoria)
    {
        $categoria->update([
            'activo' => !$categoria->activo,
        ]);

        return back()->with(
            'success',
            'Estado de la categoría actualizado correctamente.'
        );
    }
}
