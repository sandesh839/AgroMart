<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    public function images()
    {
        return $this->hasMany(ProductImage::class, 'product_id')->orderBy('id', 'desc');
    }

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function subCategory()
    {
        return $this->belongsTo(SubCategory::class, 'sub_category_id');
    }

    public function product_ratings()
    {
        return $this->hasMany(ProductRating::class)->where('status', 1);
    }
}
