<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Brand extends Model
{
    protected $primaryKey = 'id';
    protected $attributes = [
        'image' => 'logo.png'
    ];

    protected $fillable = ['brandname', 'image', 'description'];
    public function products()
    {
        return $this->hasMany(Product::class, 'brandid', 'id');
    }
}
