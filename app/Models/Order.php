<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory; // 👈 QUAN TRỌNG

class Order extends Model
{
    use HasFactory;
    public function orderProuct(){
        return $this->hasMany(OrderProduct::class);
    }
    
    public function user(){
        return $this->belongto(User::class);
    }
}
