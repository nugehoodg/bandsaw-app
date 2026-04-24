<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockMovement extends Model
{
    protected $fillable = [
        'plank_id',
        'type',
        'quantity',
        'date'
    ];

    public function plank()
    {
        return $this->belongsTo(Plank::class);
    }
}
