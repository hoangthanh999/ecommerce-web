<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{

    protected $primaryKey = 'id';

    public $timestamps = true;
    protected $fillable = [
        'proname',
        'price',
        'image',
        'status',
        'brandid',
        'cateid',
        'description'
    ];
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
    public function category()
    {
        return $this->belongsTo(Category::class, 'cateid', 'cateid')
            ->select(['cateid', 'catename']);
    }


    public function brand()
    {
        return $this->belongsTo(Brand::class, 'brandid', 'id')
            ->select(['id', 'brandname']);
    }

    public function images()
    {
        return $this->hasMany(ProductImg::class, 'product_id');
    }
}
