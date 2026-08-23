<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrafficLog extends Model
{
    protected $fillable = [
        'ip_address',
        'method',
        'url',
        'path',
        'route_name',
        'user_id',
        'status_code',
        'response_time_ms',
        'user_agent',
        'device_type',
        'country',
    ];

    protected $casts = [
        'response_time_ms' => 'decimal:2',
        'status_code' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
