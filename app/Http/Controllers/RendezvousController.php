<?php

namespace App\Http\Controllers;

use App\Models\Rendezvous;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class RendezvousController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $rendezvous = Rendezvous::all();
            return response()->json($rendezvous);
        } catch (\Throwable $th) {
            return response()->json($th);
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
            $rendezvous = Rendezvous::create($request->all());
            return response()->json($rendezvous);
        } catch (\Throwable $th) {
            return response()->json($th);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Rendezvous $rendezvous)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Rendezvous $rendezvous)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Rendezvous $rendezvous)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Rendezvous $rendezvous)
    {
        try {
            $rendezvous->delete();
            return response()->json([
                'message' => 'rendezvous deleted successfully',]);
        } catch (\Throwable $th) {
            return response()->json($th);
        }
    }
}
