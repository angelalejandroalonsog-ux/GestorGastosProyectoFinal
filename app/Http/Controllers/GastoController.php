<?php

namespace App\Http\Controllers;

use App\Mail\ReporteGastos;
use App\Models\Categoria;
use App\Models\Gasto;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class GastoController extends Controller
{
    public function index(): View
    {
        $gastos = Gasto::where('user_id', auth()->id())
            ->with('categorias')
            ->orderBy('fecha', 'desc')
            ->get();

        return view('gastos.index', compact('gastos'));
    }

    public function create(): View
    {
        $categorias = Categoria::orderBy('nombre')->get();
        $gasto = new Gasto;

        return view('gastos.create', compact('categorias', 'gasto'));
    }

    public function store(Request $request): RedirectResponse
    {
        $datos = $this->validar($request);

        $categorias = $datos['categorias'];
        unset($datos['categorias'], $datos['imagen']);

        if ($request->hasFile('imagen')) {
            $ruta = $request->file('imagen')->store('gastos', 'local');
            abort_if($ruta === false, 500, 'No se pudo guardar la imagen.');
            $datos['imagen'] = $ruta;
        }

        $gasto = $request->user()->gastos()->create($datos);

        $gasto->categorias()->sync($categorias);

        return redirect()->route('gastos.index')
            ->with('success', 'Gasto registrado correctamente.');
    }

    public function show(Gasto $gasto): View
    {
        Gate::authorize('view', $gasto);

        $gasto->load('categorias');

        return view('gastos.show', compact('gasto'));
    }

    public function edit(Gasto $gasto): View
    {
        Gate::authorize('update', $gasto);

        $categorias = Categoria::orderBy('nombre')->get();
        $gasto->load('categorias');

        return view('gastos.edit', compact('gasto', 'categorias'));
    }

    public function update(Request $request, Gasto $gasto): RedirectResponse
    {
        Gate::authorize('update', $gasto);

        $datos = $this->validar($request);

        $categorias = $datos['categorias'];
        unset($datos['categorias'], $datos['imagen']);

        $imagenAnterior = $gasto->imagen;

        if ($request->hasFile('imagen')) {
            $ruta = $request->file('imagen')->store('gastos', 'local');
            abort_if($ruta === false, 500, 'No se pudo guardar la imagen.');
            $datos['imagen'] = $ruta;
        }

        $gasto->update($datos);
        $gasto->categorias()->sync($categorias);

        if ($request->hasFile('imagen') && $imagenAnterior) {
            Storage::disk('local')->delete($imagenAnterior);
        }

        return redirect()->route('gastos.show', $gasto)
            ->with('success', 'Gasto actualizado correctamente.');
    }

    public function destroy(Gasto $gasto): RedirectResponse
    {
        Gate::authorize('delete', $gasto);

        if ($gasto->imagen) {
            Storage::disk('local')->delete($gasto->imagen);
            $gasto->imagen = null;
            $gasto->save();
        }

        $gasto->delete();

        return redirect()->route('gastos.index')
            ->with('success', 'Gasto eliminado correctamente.');
    }

    public function imagen(Gasto $gasto): Response|BinaryFileResponse|StreamedResponse
    {
        Gate::authorize('view', $gasto);

        abort_unless(
            $gasto->imagen &&
            Storage::disk('local')->exists($gasto->imagen),
            404
        );

        $ruta = Storage::disk('local')->path($gasto->imagen);

        return response()->file($ruta);
    }

    /**
     * @return array<string, mixed>
     */
    private function validar(Request $request): array
    {
        return $request->validate([
            'fecha' => 'required|date',
            'descripcion' => 'required|string|max:1000',
            'forma_pago' => 'required|in:efectivo,credito,debito',
            'monto' => 'required|numeric|decimal:0,2|min:0.01|max:99999999.99',
            'categorias' => 'required|array|min:1',
            'categorias.*' => 'required|integer|distinct|exists:categorias,id',
            'imagen' => 'nullable|image|max:10240',
        ]);
    }

    public function enviarReporte(Request $request): RedirectResponse
    {
        $usuario = $request->user();

        $fecha = now('America/Mexico_City');

        $gastos = $usuario->gastos()
            ->with('categorias')
            ->whereMonth('fecha', $fecha->month)
            ->whereYear('fecha', $fecha->year)
            ->orderBy('fecha', 'desc')
            ->get();

        $total = (float) $gastos->sum('monto');

        $fecha->locale('es');
        $mes = $fecha->translatedFormat('F Y');

        Mail::to($usuario->email)->send(
            new ReporteGastos(
                $usuario,
                $gastos,
                $mes,
                $total
            )
        );

        return redirect()->route('gastos.index')
            ->with('success', 'Reporte mensual generado correctamente.');
    }
}
