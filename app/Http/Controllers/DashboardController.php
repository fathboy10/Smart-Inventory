<?php

namespace App\Http\Controllers;

use App\Models\Ingredient;
use App\Models\Batch;
use App\Models\StockMovement;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalIngredients = Ingredient::count();
    
        $totalStock = Batch::sum('quantity_remaining');
    
        $nearExpiry = Batch::where('quantity_remaining', '>', 0)
            ->whereBetween('expiry_date', [
                now()->toDateString(),
                now()->addDays(3)->toDateString()
            ])
            ->count();
    
        $lowStock = Ingredient::withSum('batches', 'quantity_remaining')
            ->get()
            ->filter(function ($ingredient) {
                return ($ingredient->batches_sum_quantity_remaining ?? 0)
                    <= $ingredient->minimum_stock;
            })
            ->count();
    
        return view('dashboard', compact(
            'totalIngredients',
            'totalStock',
            'nearExpiry',
            'lowStock'
        ));
    }
}
