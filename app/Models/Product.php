<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name',
        'description',
        'category_id',
        'size',
        'price_per_day',
        'availability',
    ];

    protected $casts = [
        'availability' => 'boolean',
        'price_per_day' => 'decimal:2',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function media()
    {
        return $this->hasMany(ProductMedia::class);
    }

    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }
}
