<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = [
        'name',
        'classificationId',
    ];

    public function classification(){
        return $this->belongsTo(Classification::class,"classificationId","id");
    }
    public function types(){
        return $this->hasMany(Type::class,"categoryId","id");
    }
}
