<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TipoComida;

class TipoComidaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         $tipoComidas = TipoComida::all();
         return view('tipo_comidas.index', compact('tipoComidas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         return view('tipo_comidas.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        TipoComida::create([
        'nombre_categoria' => $request->nombre_categoria
        ]);

        return redirect()->route('tipo.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(TipoComida $tipoComida)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
{
    $tipo = TipoComida::findOrFail($id);
    return view('tipo_comidas.edit', compact('tipo'));
}

    /**
     * Update the specified resource in storage.
     */

    public function update(Request $request, $id)
    {
        $request->validate([
            'nombre_categoria' => 'required'
        ]);

        $tipo = TipoComida::findOrFail($id);

        $tipo->update([
            'nombre_categoria' => $request->nombre_categoria
        ]);

        return redirect()->route('tipo.index')
                ->with('success','Categoría actualizada');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(TipoComida $tipo)
    {
        $tipo->delete();

        return redirect()->route('tipo.index')
                ->with('success','Categoría eliminada');
    }
}
