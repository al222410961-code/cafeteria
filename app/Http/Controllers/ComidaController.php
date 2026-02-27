<?php

namespace App\Http\Controllers;

use App\Models\Comida;
use App\Models\TipoComida;
use Illuminate\Http\Request;

class ComidaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $comidas = Comida::with('tipo')->get();
        return view('comidas.index', compact('comidas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $tipos = TipoComida::all();
        return view('comidas.create', compact('tipos'));


    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         Comida::create($request->all());

    return redirect()->route('comidas.index')
            ->with('success','Comida registrada');
    }

    /**
     * Display the specified resource.
     */
    public function show(Comida $comida)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Comida $comida)
    {
        $tipos = TipoComida::all();

        return view('comidas.edit', compact('comida','tipos'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Comida $comida)
    {

        $comida->update($request->all());

        return redirect()->route('comidas.index')
                ->with('success','Comida actualizada');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Comida $comida)
    {

        $comida->delete();

        return redirect()->route('comidas.index')
                ->with('success','Comida eliminada');
    }
}
