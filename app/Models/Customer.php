<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;

    protected $primaryKey = 'customerid';

    protected $fillable = [
        'fullname',
        'phone',
        'email',
        'address',
        'dob',
        'gender'
    ];

    public function orders()
    {
        return $this->hasMany(Order::class, 'customerid');
    }
}
