<?php

namespace App\Http\Controllers;

use App\Models\Disponibilte;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DisponibilteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $disponibiltes = Disponibilte::all();
            return response()->json($disponibiltes);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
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
    public function store(Request $request)
    {
        try {
            $disponibilte = Disponibilte::create($request->all());
            return response()->json($disponibilte);
        }catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Disponibilte $disponibilte)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Disponibilte $disponibilte)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Disponibilte $disponibilte)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Disponibilte $disponibilte)
    {
        try {
            $disponibilte->delete();
            return response()->json(['message' => 'Disponibilte deleted successfully']);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
