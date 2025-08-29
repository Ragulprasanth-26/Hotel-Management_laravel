<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
     use HasFactory;

    protected $fillable = [
         'Ordername', 'customerNo', 'quantity','amount','status', // Add the fields you want to allow
    ];
}
