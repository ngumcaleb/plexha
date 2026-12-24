<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReviewAction extends Model
{
    use HasFactory;

    protected $fillable = [
        'reviewer_id',
        'subject_type',
        'subject_id',
        'action',
        'from_status',
        'to_status',
        'reason',
    ];

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewer_id');
    }

    public function subject()
    {
        return $this->morphTo('subject', 'subject_type', 'subject_id');
    }
}
