<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory; // 👈 QUAN TRỌNG


class Category extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'desc'];
    public function products()
    {
        return $this->hasMany(product::class);
    }
}
