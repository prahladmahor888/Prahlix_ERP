<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'content',
        'category',
        'pinned',
        'posted_by_user_id',
    ];

    public function author()
    {
        return $this->belongsTo(User::class, 'posted_by_user_id');
    }
}
