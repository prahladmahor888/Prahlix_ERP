<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RecurringExpense extends Model
{
    protected $fillable = [
        'title',
        'category',
        'amount',
        'billing_cycle',
        'next_due_date',
        'vendor',
        'status',
    ];

    protected $casts = [
        'next_due_date' => 'date',
        'amount' => 'decimal:2',
    ];
}
