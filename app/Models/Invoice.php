<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    use HasFactory;
     
     protected $table = 'invoices';

    // Fields you can mass assign
    protected $fillable = [
        'customer_id',
        'grand_total',
    ];
}
