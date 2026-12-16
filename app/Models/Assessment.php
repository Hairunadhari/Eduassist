<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Assessment extends Model
{
    use HasFactory;

    protected $fillable = [
        'application_id',
        'score_details',
        'total_score',
        'recommendation',
        'assessed_at',
    ];

    protected function casts(): array
    {
        return [
            'score_details' => 'array',
            'total_score' => 'decimal:2',
            'assessed_at' => 'datetime',
        ];
    }

    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }
}
