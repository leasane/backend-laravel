<?php

namespace App\Http\Controllers;

use App\Models\Justificatif;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class JustificatifController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $justificatifs = Justificatif::all();
            return response()->json($justificatifs);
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
            $justificatif = Justificatif::create($request->all());
            return response()->json($justificatif);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Justificatif $justificatif)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Justificatif $justificatif)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Justificatif $justificatif)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Justificatif $justificatif)
    {
        try {
            $justificatif->delete();
            return response()->json(['message' => 'Disponibilte deleted successfully'], 204);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
