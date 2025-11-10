<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_date',
        'order_number',
        'customer_id',
        'cash_id',
        'total_cost_before',
        'percent_discount',
        'amount_discount',
        'input_payment',
        'return_payment',
        'total_cost',
        'status',
        'image',
        'description',
        'type_payment',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}
