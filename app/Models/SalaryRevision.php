<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalaryRevision extends Model
{
    protected $fillable = [
        'user_id',
        'previous_gross',
        'new_gross',
        'effective_date',
        'revised_by',
        'reason',
    ];

    protected $casts = [
        'effective_date' => 'date',
        'previous_gross' => 'decimal:2',
        'new_gross' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function reviser()
    {
        return $this->belongsTo(User::class, 'revised_by');
    }
}
