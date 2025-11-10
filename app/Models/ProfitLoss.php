<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProfitLoss extends Model
{
    use HasFactory;

    protected $fillable = [
        'cash_id',
        'transaction_id',
        'order_id',
        'purchase_id',
        'date',
        'category',
        'amount',
    ];
}
