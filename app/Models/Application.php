<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Application extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'parent_income',
        'dependents',
        'parent_job',
        'house_status',
        'sktm_path',
        'status',
        'revision_note',
    ];

    protected function casts(): array
    {
        return [
            'parent_income' => 'integer',
            'dependents' => 'integer',
        ];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function assessment(): HasOne
    {
        return $this->hasOne(Assessment::class);
    }

    public function survey(): HasOne
    {
        return $this->hasOne(Survey::class);
    }

        public const ACTIVE_STATUSES = [
        'submitted',
        'revision',
        'verified',
        'recommended',
        'under_review',
        'surveyed',
    ];
}
