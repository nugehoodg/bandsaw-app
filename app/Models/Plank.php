<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Plank extends Model
{
    protected $fillable = [
        'type',
        'length',
        'width',
        'thickness',
        'quantity',
        'production_date',
        'notes'
    ];

    public function movements()
    {
        return $this->hasMany(StockMovement::class);
    }
}
