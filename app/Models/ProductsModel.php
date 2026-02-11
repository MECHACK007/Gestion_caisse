<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductsModel extends Model
{
    protected $table = 'products';
    protected $fillable = ['name', 'price', 'stock', 'category', 'image_url'];
    protected $casts = [
        'price' => 'decimal:2',
        'stock' => 'integer'
    ];

    public function getStockAttribute($value)
    {
        return max(0, $value);
    }
}
