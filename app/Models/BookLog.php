<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BookLog extends Model
{
    protected $fillable = [
        'user_id',
        'action',
        'book_id',
        'book_designation',
        'ip_address',
        'origin',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
