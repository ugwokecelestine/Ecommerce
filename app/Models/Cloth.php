<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cloth extends Model
{
          protected $fillable = [
        'title',
        'description',
        'image',
        'catagory',
        'quantity',
        'price',
        'discount_price',

    ];
}
