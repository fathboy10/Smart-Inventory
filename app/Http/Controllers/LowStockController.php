<?php

namespace App\Http\Controllers;

use App\Models\Ingredient;
use Illuminate\Http\Request;

class LowStockController extends Controller
{
    public function index()
    {
        $ingredients = Ingredient::withSum('batches', 'quantity_remaining')
            ->get()
            ->filter(function ($ingredient) {
                return ($ingredient->batches_sum_quantity_remaining ?? 0)
                    <= $ingredient->minimum_stock;
            });
    
        return view('low_stock.index', compact('ingredients'));
    }
}
