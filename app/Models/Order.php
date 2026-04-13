<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $table = 'orders';
    protected $primaryKey = 'id';
    public $incrementing = true;
    public $timestamps = true;

    protected $fillable = [
        'customerid',
        'order_date',
        'status',
        'note',
        'total',
        'payment_method',
        'shipping_address',
    ];

    // Mối quan hệ: 1 order thuộc về 1 customer
    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customerid', 'customerid');
    }

    // Mối quan hệ: 1 order có nhiều order item
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class, 'order_id', 'id');
    }
}
