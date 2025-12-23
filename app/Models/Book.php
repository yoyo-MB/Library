<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = [
        'title',
        'author',
        'publisher',
        'description',
        'qtyInStock',
        'price',
        'imgUrl',
        'typeId',
    ];
    public function type(){
        return $this->belongsTo(Type::class,"typeId","id");
    }
   
}
