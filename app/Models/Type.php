<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Type extends Model
{
    protected $fillable = [
        'name',
        'edition',
        'categoryId',
    ];
    public function category(){
        return $this->belongsTo(Category::class,"categoryId","id");}
    public function books(){
        return $this->hasMany(Book::class,"typeId","id");
    }


}
