<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;
     protected $table = 'customers';

    // Fields you can mass assign
    protected $fillable = [
        'name',
        'mobile',
    ];
}
