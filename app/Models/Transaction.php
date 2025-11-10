<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'date',
        'transaction_category_id',
        'cash_id',
        'name',
        'amount',
        'description',
        'image',
    ];

    public function cash()
    {
        return $this->belongsTo(Cash::class);
    }

    public function category()
    {
        return $this->belongsTo(TransactionCategory::class, 'transaction_category_id');
    }
}
