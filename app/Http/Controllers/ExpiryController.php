<?php

namespace App\Http\Controllers;

use App\Models\Batch;
use Illuminate\Http\Request;

class ExpiryController extends Controller
{
    public function index()
    {
        $nearExpiry = Batch::with('ingredient')
            ->where('quantity_remaining', '>', 0)
            ->whereBetween('expiry_date', [
                now()->toDateString(),
                now()->addDays(3)->toDateString()
            ])
            ->get();
    
        $expired = Batch::with('ingredient')
            ->where('quantity_remaining', '>', 0)
            ->where('expiry_date', '<', now()->toDateString())
            ->get();
    
        return view('expiry.index', compact('nearExpiry', 'expired'));
    }
}
