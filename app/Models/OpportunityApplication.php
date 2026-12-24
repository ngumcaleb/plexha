<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OpportunityApplication extends Model
{
    use HasFactory;

    protected $fillable = [
        'listing_id',
        'student_id',
        'applicant_name',
        'applicant_email',
        'phone',
        'cover_letter',
        'resume_url',
        'answers',
        'status',
    ];

    protected function casts(): array
    {
        return ['answers' => 'array'];
    }

    public function listing(): BelongsTo
    {
        return $this->belongsTo(Listing::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }
}
