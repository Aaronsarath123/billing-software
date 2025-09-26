<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvoiceItem extends Model
{
    use HasFactory;
     protected $table = 'invoiceitems';

    // Fields you can mass assign
    protected $fillable = [
        'product_id',
        'price',
        'qty',
        'tax',
        'total',
        'invoice_id',
    ];
}
