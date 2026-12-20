<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Batch extends Model
{
    protected $fillable = [
        'ingredient_id',
        'batch_code',
        'quantity_initial',
        'quantity_remaining',
        'entry_date',
        'expiry_date'
    ];

    public function ingredient()
    {
        return $this->belongsTo(Ingredient::class);
    }
}