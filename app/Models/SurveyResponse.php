<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SurveyResponse extends Model
{
    use HasFactory;

    protected $fillable = [
        'ar_session_id',
        'product_id',
        'respondent_age',
        'respondent_gender',
        'screening_ar_experience',
        'screening_furniture_consumer',
        'answers',
    ];

    protected $casts = [
        'answers' => 'array',
    ];

    public function arSession(): BelongsTo
    {
        return $this->belongsTo(ArSession::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
