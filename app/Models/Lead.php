<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{
    protected $fillable = [
        'client_id',
        'title',
        'source',
        'requirement_summary',
        'deal_value',
        'pipeline_stage',
    ];

    protected $casts = [
        'deal_value' => 'decimal:2',
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }
}
