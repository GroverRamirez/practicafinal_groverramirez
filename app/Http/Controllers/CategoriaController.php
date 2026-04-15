<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCategoriaRequest;
use App\Http\Requests\UpdateCategoriaRequest;
use App\Models\Categoria;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Illuminate\Support\Facades\Storage;

class CategoriaController extends Controller
{
    // Listado con búsqueda y paginación
    public function index(Request $request): View
    {
        $buscar = trim((string) $request->query('buscar', ''));
        $categorias = $this->categoriasQuery($buscar)
            ->withCount('productos')
            ->orderByDesc('id')
            ->paginate(7)
            ->withQueryString();

        return view('categorias.index', compact('categorias', 'buscar'));
    }

    // Formulario de creación
    public function create(): View
    {
        return view('categorias.create');
    }

    // Guarda nueva categoría
    public function store(StoreCategoriaRequest $request): RedirectResponse
    {
        Categoria::create([...$request->validated(), 'estado' => 'activo']);

        return redirect()->route('categorias.index')
            ->with('success', 'Categoría creada correctamente.');
    }

    // Formulario de edición
    public function edit(Categoria $categoria): View
    {
        return view('categorias.edit', compact('categoria'));
    }

    // Actualiza categoría existente
    public function update(UpdateCategoriaRequest $request, Categoria $categoria): RedirectResponse
    {
        $categoria->update($request->validated());

        return redirect()->route('categorias.index')
            ->with('success', 'Categoría actualizada correctamente.');
    }

    // Elimina categoría y sus imágenes relacionadas
    public function destroy(Categoria $categoria): RedirectResponse
    {
        $categoria->load('productos');
        foreach ($categoria->productos as $producto) {
            if ($producto->imagen) {
                Storage::disk('public')->delete($producto->imagen);
            }
        }
        $categoria->delete();

        return redirect()->route('categorias.index')
            ->with('success', 'Categoría eliminada correctamente.');
    }

    // Reporte PDF
    public function reportePdf(): Response
    {
        $categorias = Categoria::withCount('productos')
            ->orderBy('nombre')->get();
        $fechaGeneracion = now();

        $pdf = Pdf::loadView(
            'categorias.reporte-pdf',
            compact('categorias', 'fechaGeneracion')
        )->setPaper('a4', 'portrait');

        return $pdf->stream('reporte-categorias.pdf');
    }

    // Reporte Excel (HTML con headers)
    public function reporteExcel(): \Illuminate\Http\Response
    {
        $categorias = Categoria::withCount('productos')
            ->orderBy('nombre')->get();
        $fechaGeneracion = now();
        $nombreArchivo   = 'categorias-' . now()->format('Ymd') . '.xls';

        return response()
            ->view('categorias.reporte-excel', compact('categorias', 'fechaGeneracion'))
            ->header('Content-Type', 'application/vnd.ms-excel; charset=UTF-8')
            ->header('Content-Disposition', 'attachment; filename="' . $nombreArchivo . '"');
    }

    // Método privado reutilizable para búsqueda
    private function categoriasQuery(string $buscar)
    {
        return Categoria::query()->when($buscar !== '', function ($query) use ($buscar) {
            $query->where(function ($sub) use ($buscar) {
                $sub->where('nombre', 'like', "%{$buscar}%")
                    ->orWhere('descripcion', 'like', "%{$buscar}%")
                    ->orWhere('estado', 'like', "%{$buscar}%");
            });
        });
    }
}
