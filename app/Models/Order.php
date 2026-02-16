<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    const STATUS_ORDERED = 'ordered';
    const STATUS_DONE = 'done';
    const STATUS_PAID = 'paid';

    protected $fillable = [
        'order_number',
        'cashier_id',
        'waiters_id',
        'chef_id',
        'table_number',
        'customer_name',
        'status',
        'total_price'
    ];

    public function cashier()
    {
        return $this->belongsTo(User::class, 'cashier_id');
    }

    public function waiters()
    {
        return $this->belongsTo(User::class, 'waiters_id');
    }

    public function chef()
    {
        return $this->belongsTo(User::class, 'chef_id');
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}
