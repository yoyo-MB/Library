<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'userId',
        'phonenumber',
        'location',
        'price',
        'note'
    ];

    public function user()
    {
        return $this->belongsTo(User::class,'userId','id');
    }

    public function Orderitem()
    {
        return $this->hasMany(OrderItem::class,'orderId','id');
    }
}

