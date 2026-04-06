<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    // Relationships
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
    protected $fillable = ['name', 'slug', 'description', 'price', 'stock', 'image', 'category_id'];
}