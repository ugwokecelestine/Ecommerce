<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Notifications\Notifiable;

class Order extends Model
{

    use HasFactory;

    use Notifiable;

        protected $fillable = [
        'name',
        'email',
        'phone',
        'address',
        'user_id',
        'discount_price',
        'discount_price',
        'product_title',
        'quantity',
        'price',
        'image',
        'product_id',
        'payment_status',
        'delivery_status',
        'paystack_reference',


    ];



}
