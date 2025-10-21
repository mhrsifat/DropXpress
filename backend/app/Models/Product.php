<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model {
    protected $fillable = [
        'title', 'slug', 'sku', 'description',
        'price', 'cost_price', 'stock',
        'category_id', 'supplier_id',
        'imported_from', 'status'
    ];

    public function category() {
        return $this->belongsTo(Category::class);
    }

    public function supplier() {
        return $this->belongsTo(Supplier::class);
    }

    public function images() {
        return $this->hasMany(ProductImage::class);
    }

    public function media() {
        return $this->morphMany(MediaUpload::class, 'model');
    }
}