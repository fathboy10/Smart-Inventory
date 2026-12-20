<?php

namespace App\Http\Controllers;

use App\Models\Ingredient;
use App\Models\Category;
use Illuminate\Http\Request;

class IngredientController extends Controller
{
    public function index()
    {
        $ingredients = Ingredient::with('category')->get();

        return view('ingredients.index', compact('ingredients'));
    }

    public function create()
    {
        $categories = Category::all();

        return view('ingredients.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required',
            'unit' => 'required',
            'minimum_stock' => 'required|integer|min:0'
        ]);

        Ingredient::create([
            'category_id' => $request->category_id,
            'name' => $request->name,
            'unit' => $request->unit,
            'minimum_stock' => $request->minimum_stock
        ]);

        return redirect('/ingredients');
    }

    public function edit(int $id)
    {
        $ingredient = Ingredient::findOrFail($id);
        $categories = Category::all();

        return view('ingredients.edit', compact('ingredient', 'categories'));
    }

    public function update(Request $request, int $id)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required',
            'unit' => 'required',
            'minimum_stock' => 'required|integer|min:0'
        ]);

        $ingredient = Ingredient::findOrFail($id);

        $ingredient->update([
            'category_id' => $request->category_id,
            'name' => $request->name,
            'unit' => $request->unit,
            'minimum_stock' => $request->minimum_stock
        ]);

        return redirect('/ingredients');
    }

    public function destroy(int $id)
    {
        $ingredient = Ingredient::findOrFail($id);
    
        $ingredient->delete();
    
        return redirect('/ingredients');
    }
}