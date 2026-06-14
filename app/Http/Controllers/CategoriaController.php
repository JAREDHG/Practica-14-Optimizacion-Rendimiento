<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Http\Resources\CategoriaResource;
use App\Http\Resources\ProductoResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class CategoriaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Guardamos en caché por 3600 segundos (1 hora) [cite: 182]
        $categorias = Cache::remember('categorias.todas', 3600, function () {
            return CategoriaResource::collection(
                Categoria::with('productos')->get()
            )->toArray(request());
        });

        return response()->json(['data' => $categorias]);
    }

    public function productos(Categoria $categoria)
    {
        // Filtra productos por la categoría seleccionada
        return ProductoResource::collection(
            $categoria->productos()->with('categoria')->get()
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $cat = Categoria::create($request->all());
        Cache::forget('categorias.todas');
        return new CategoriaResource($cat);
    }

    /**
     * Display the specified resource.
     */
    public function show(Categoria $categoria)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Categoria $categoria)
    {
        $categoria->update($request->all());
        Cache::forget('categorias.todas');
        return new CategoriaResource($categoria);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Categoria $categoria)
    {
        $categoria->delete();
        Cache::forget('categorias.todas');
        return response()->json(null, 204);
    }
}
