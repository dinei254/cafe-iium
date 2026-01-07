<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use App\Models\MenuItem;

class Cafeteria extends Model
{
     protected $fillable = ['name', 'location', 'user_id'];
     public function menuItems()
{
    return $this->hasMany(MenuItem::class);
}
public function orders()
{
    return $this->hasMany(\App\Models\Order::class);
}
public function categories()
{
    return $this->hasMany(\App\Models\Category::class);
}
public function user()
{
    return $this->belongsTo(\App\Models\User::class);
}


}
