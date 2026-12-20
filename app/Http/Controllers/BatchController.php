<?php

namespace App\Http\Controllers;

use App\Models\Batch;
use App\Models\Ingredient;
use App\Models\StockMovement;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;


class BatchController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $batches = Batch::with('ingredient')->get();
    
        $movements = StockMovement::with('ingredient', 'user')
            ->where('type', 'masuk')
            ->latest()
            ->get();
    
        return view('batches.index', compact('batches', 'movements'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $ingredients = Ingredient::all();

        return view('batches.create', compact('ingredients'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $request->validate([
            'ingredient_id' => 'required|exists:ingredients,id',
            'quantity' => 'required|integer|min:1',
            'entry_date' => 'required|date',
            'expiry_date' => 'required|date|after_or_equal:entry_date'
        ]);

        $batch = Batch::create([
            'ingredient_id' => $request->ingredient_id,
            'batch_code' => 'BATCH-' . time(),
            'quantity_initial' => $request->quantity,
            'quantity_remaining' => $request->quantity,
            'entry_date' => $request->entry_date,
            'expiry_date' => $request->expiry_date
        ]); 

        StockMovement::create([
            'ingredient_id' => $request->ingredient_id,
            'batch_id' => $batch->id,
            'user_id' => Auth::id(),
            'type' => 'masuk',
            'quantity' => $request->quantity,
            'notes' => 'Stok masuk',
            'movement_date' => $request->entry_date
        ]);

        return redirect('/batches');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
