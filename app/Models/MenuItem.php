<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MenuItem extends Model
{
    protected $fillable = [
        'cafeteria_id',
        'category_id',
        'name',
        'price',
        'image',
        'status',
    ];

    public function cafeteria()
    {
        return $this->belongsTo(\App\Models\Cafeteria::class);
    }

    public function category()
    {
        return $this->belongsTo(\App\Models\Category::class);
    }
    public function reviews()
{
    return $this->hasMany(Review::class);
}

}
