<?php

namespace App\Http\Controllers\Tienda;

use App\Http\Controllers\Controller;
use App\Models\Tienda\Categoria;
use App\Models\Tienda\Producto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProductoController extends Controller
{
    // LISTAR PRODUCTOS
    public function index()
    {
        $productos = Producto::with('categoria')
            ->latest()
            ->paginate(12);

        return view('tienda.productos.index', compact('productos'));
    }

    // FORMULARIO DE REGISTRO
    public function create()
    {
        $categorias = Categoria::where('activo', true)
            ->orderBy('nombre')
            ->get();

        return view('tienda.productos.create', compact('categorias'));
    }

    // REGISTRAR PRODUCTO
    public function store(Request $request)
    {
        $validated = $request->validate([
            'categoria_id' => [
                'required',
                Rule::exists('tienda_categorias', 'id')
                    ->where('activo', true),
            ],
            'codigo_sku' => [
                'nullable',
                'string',
                'max:60',
                'unique:tienda_productos,codigo_sku',
            ],
            'nombre' => ['required', 'string', 'max:150'],
            'fotografia' => ['nullable', 'image', 'max:2048'],
            'descripcion' => ['nullable', 'string'],
            'precio_compra' => ['required', 'numeric', 'min:0'],
            'precio_venta' => ['required', 'numeric', 'gt:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'stock_minimo' => ['required', 'integer', 'min:0'],
        ]);

        if ($request->hasFile('fotografia')) {
            $validated['fotografia'] = $request->file('fotografia')
                ->store('tienda/productos', 'public');
        }

        $validated['creado_por'] = Auth::id();
        $validated['activo'] = true;

        Producto::create($validated);

        return redirect()
            ->route('tienda.productos.index')
            ->with('success', 'Producto registrado correctamente.');
    }

    // FORMULARIO DE EDICIÓN
    public function edit(Producto $producto)
    {
        $categorias = Categoria::where('activo', true)
            ->orWhere('id', $producto->categoria_id)
            ->orderBy('nombre')
            ->get();

        return view(
            'tienda.productos.edit',
            compact('producto', 'categorias')
        );
    }

    // ACTUALIZAR PRODUCTO
    public function update(Request $request, Producto $producto)
    {
        $validated = $request->validate([
            'categoria_id' => ['required', 'exists:tienda_categorias,id'],
            'codigo_sku' => [
                'nullable',
                'string',
                'max:60',
                Rule::unique('tienda_productos', 'codigo_sku')
                    ->ignore($producto->id),
            ],
            'nombre' => ['required', 'string', 'max:150'],
            'fotografia' => ['nullable', 'image', 'max:2048'],
            'descripcion' => ['nullable', 'string'],
            'precio_compra' => ['required', 'numeric', 'min:0'],
            'precio_venta' => ['required', 'numeric', 'gt:0'],
            'stock_minimo' => ['required', 'integer', 'min:0'],
        ]);

        // Actualizar fotografía
        if ($request->hasFile('fotografia')) {

            $fotografiaAnterior = $producto->fotografia;

            $nuevaFotografia = $request->file('fotografia')
                ->store('tienda/productos', 'public');

            $validated['fotografia'] = $nuevaFotografia;

        }

        // Estado del producto
        $validated['activo'] = $request->boolean('activo');

        // Usuario que realizó la actualización
        $validated['actualizado_por'] = Auth::id();

        $producto->update($validated);

        // Eliminar fotografía anterior después de actualizar
        if (
            $request->hasFile('fotografia') &&
            !empty($fotografiaAnterior)
        ) {
            Storage::disk('public')->delete($fotografiaAnterior);
        }

        return redirect()
            ->route('tienda.productos.index')
            ->with('success', 'Producto actualizado correctamente.');
    }

    // ELIMINAR PRODUCTO: SOLO ADMINISTRADOR
    public function destroy(Producto $producto)
    {
        $esAdministrador = in_array(
            Auth::user()->role,
            ['admin', 'administrador', 'administrator']
        );

        abort_unless($esAdministrador, 403);

        // No eliminar productos con existencias
        if ($producto->stock > 0) {
            return back()->with(
                'error',
                'No se puede eliminar un producto con existencias. Desactívalo primero.'
            );
        }

        // Eliminar fotografía
        if ($producto->fotografia) {
            Storage::disk('public')->delete($producto->fotografia);
        }

        $producto->delete();

        return redirect()
            ->route('tienda.productos.index')
            ->with('success', 'Producto eliminado correctamente.');
    }
}
