<?php

namespace App\Http\Controllers;

use App\Models\Recept;
use App\Http\Requests\StoreReceptRequest;
use App\Http\Requests\UpdateReceptRequest;

class ReceptController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Recept::all();
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreReceptRequest $request)
    {
        $recept = Recept::create($request->validated());
        return response()->json($recept, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Recept $recept)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Recept $recept)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateReceptRequest $request, Recept $recept)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Recept $recept)
    {
        Recept::find($recept)->delete();
    }

    public function szures(int $kat_id)
    {
        return Recept::with('kategoria')->where('kat_id', $kat_id)->get();
    }
}
