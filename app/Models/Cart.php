<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    protected $fillable = [
        'userId', 
        'bookId', 
        'quantity'
    ];

    public function user()
    {
        return $this->belongsTo(User::class,'userId','id');
    }

    public function book()
    {
        return $this->belongsTo(Book::class,'bookId','id');
    }

    protected $appends = ['total'];
    //doesn't save database

    public function getTotalAttribute()
    {
        $price = (int) ($this->book->price ?? 0);
        return (int) $this->quantity * $price;
    }
    public function decrease(){
        return $this->book()->update(
            [
                'qtyInStock'=>$this->book->qtyInStock - $this->quantity
            ]
        );
    }
}

