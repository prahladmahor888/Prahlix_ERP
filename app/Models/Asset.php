<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Asset extends Model
{
    protected $fillable = [
        'name',
        'asset_tag',
        'serial_number',
        'mac_address',
        'category',
        'condition',
        'current_assignee_id',
        'purchase_date',
        'purchase_cost',
    ];

    protected $casts = [
        'purchase_date' => 'date',
        'purchase_cost' => 'decimal:2',
    ];

    public function currentAssignee()
    {
        return $this->belongsTo(User::class, 'current_assignee_id');
    }

    public function histories()
    {
        return $this->hasMany(AssetHistory::class);
    }
}
