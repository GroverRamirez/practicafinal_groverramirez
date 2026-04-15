<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductoRequest;
use App\Http\Requests\UpdateProductoRequest;
use App\Models\Categoria;
use App\Models\Producto;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Illuminate\Support\Facades\Storage;

class ProductoController extends Controller
{
    // Listado con búsqueda y paginación
    public function index(Request $request): View
    {
        $buscar = trim((string) $request->query('buscar', ''));
        $productos = Producto::with('categoria')
            ->when($buscar !== '', function ($query) use ($buscar) {
                $query->where(function ($sub) use ($buscar) {
                    $sub->where('nombre', 'like', "%{$buscar}%")
                        ->orWhere('descripcion', 'like', "%{$buscar}%");
                });
            })
            ->orderByDesc('id')
            ->paginate(7)
            ->withQueryString();

        return view('productos.index', compact('productos', 'buscar'));
    }

    // Formulario de creación
    public function create(): View
    {
        $categorias = Categoria::where('estado', 'activo')->orderBy('nombre')->get();
        return view('productos.create', compact('categorias'));
    }

    // Guarda producto con imagen opcional
    public function store(StoreProductoRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('imagen')) {
            $data['imagen'] = $request->file('imagen')->store('productos', 'public');
        }

        Producto::create($data);

        return redirect()->route('productos.index')
            ->with('success', 'Producto creado correctamente.');
    }

    // Formulario de edición
    public function edit(Producto $producto): View
    {
        $categorias = Categoria::where('estado', 'activo')->orderBy('nombre')->get();
        return view('productos.edit', compact('producto', 'categorias'));
    }

    // Actualiza producto, reemplaza imagen si se sube una nueva
    public function update(UpdateProductoRequest $request, Producto $producto): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('imagen')) {
            if ($producto->imagen) {
                Storage::disk('public')->delete($producto->imagen);
            }
            $data['imagen'] = $request->file('imagen')->store('productos', 'public');
        }

        $producto->update($data);

        return redirect()->route('productos.index')
            ->with('success', 'Producto actualizado correctamente.');
    }

    // Elimina producto y su imagen
    public function destroy(Producto $producto): RedirectResponse
    {
        if ($producto->imagen) {
            Storage::disk('public')->delete($producto->imagen);
        }
        $producto->delete();

        return redirect()->route('productos.index')
            ->with('success', 'Producto eliminado correctamente.');
    }

    // Reporte PDF
    public function reportePdf(): Response
    {
        $productos = Producto::with('categoria')->orderBy('nombre')->get();
        $fechaGeneracion = now();

        $pdf = Pdf::loadView(
            'productos.reporte-pdf',
            compact('productos', 'fechaGeneracion')
        )->setPaper('a4', 'landscape');

        return $pdf->stream('reporte-productos.pdf');
    }

    // Reporte Excel (HTML con headers)
    public function reporteExcel(): \Illuminate\Http\Response
    {
        $productos = Producto::with('categoria')->orderBy('nombre')->get();
        $fechaGeneracion = now();
        $nombreArchivo   = 'productos-' . now()->format('Ymd') . '.xls';

        return response()
            ->view('productos.reporte-excel', compact('productos', 'fechaGeneracion'))
            ->header('Content-Type', 'application/vnd.ms-excel; charset=UTF-8')
            ->header('Content-Disposition', 'attachment; filename="' . $nombreArchivo . '"');
    }
}
