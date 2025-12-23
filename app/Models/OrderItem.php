<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $table = 'orderitems';

    protected $fillable = [
        'orderId',
        'bookId',
        'quantity'
    ];

    public function order()
    {
        return $this->belongsTo(Order::class,'orderId','id');
    }

    public function book()
    {
        return $this->belongsTo(Book::class,'bookId','id');
    }
}

