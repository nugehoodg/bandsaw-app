<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    protected $fillable = [
        'invoice_number',
        'customer_name',
        'customer_address',
        'customer_phone',
        'payment_method',
        'is_paid',
        'total_amount',
        'date'
    ];

    public function items()
    {
        return $this->hasMany(InvoiceItem::class);
    }
}
