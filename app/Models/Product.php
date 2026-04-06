<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    // Các cột cho phép nhập dữ liệu vào
    protected $fillable = ['name', 'price', 'quantity', 'image', 'category_id'];

    // Quan hệ Nghịch đảo: Product thuộc về Category
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}