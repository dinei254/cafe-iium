<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
    'user_id',
    'cafeteria_id',
    'total_price',
    'status'
];
public function items()
{
    return $this->hasMany(\App\Models\OrderItem::class);
}

public function user()
{
    return $this->belongsTo(\App\Models\User::class);
}


}
