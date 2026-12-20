<?php

namespace App\Http\Controllers;

use App\Models\Batch;
use App\Models\Ingredient;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class StockOutController extends Controller
{
    public function index()
    {
        $movements = StockMovement::with('ingredient', 'batch', 'user')
            ->where('type', 'keluar')
            ->latest()
            ->get();
    
        return view('stock_out.index', compact('movements'));
    }

    public function create()
    {
        $ingredients = Ingredient::all();

        return view('stock_out.create', compact('ingredients'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'ingredient_id' => 'required|exists:ingredients,id',
            'quantity' => 'required|integer|min:1'
        ]);

        $batches = Batch::where('ingredient_id', $request->ingredient_id)
            ->where('quantity_remaining', '>', 0)
            ->orderBy('entry_date', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        $totalStock = $batches->sum('quantity_remaining');

        if ($totalStock < $request->quantity) {
            return back()->withErrors([
                'quantity' => 'Stok tidak mencukupi!'
            ]);
        }
        
        DB::transaction(function () use ($batches, $request) {

            $remaining = $request->quantity;

            foreach ($batches as $batch) {

                if ($remaining <= 0) {
                    break;
                }

                $taken = min($batch->quantity_remaining, $remaining);

                $batch->decrement('quantity_remaining', $taken);

                StockMovement::create([
                    'ingredient_id' => $batch->ingredient_id,
                    'batch_id' => $batch->id,
                    'user_id' => Auth::id(),
                    'type' => 'keluar',
                    'quantity' => $taken,
                    'notes' => 'Stok keluar FIFO',
                    'movement_date' => now()->toDateString()
                ]);

                $remaining -= $taken;

            }

        });

        return redirect('/stock-out');
    }

    
}
