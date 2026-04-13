<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    //
    protected $primaryKey = 'cateid';
    protected $attributes = [
        'description' => 'chưa có mô tả'
    ];

    protected $fillable = ['catename', 'description', 'image'];

    public function products()
    {
        return $this->hasMany(Product::class, 'cateid', 'cateid');
    }
}
