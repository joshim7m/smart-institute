<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TrainerDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'trainer_id',
        'father_name',
        'mother_name',
        'present_address',
        'permanent_address',
        'date_of_birth',
        'religion',
        'nationality',
        'mobile',
        'nid',
        'photo',
    ];

    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
        ];
    }

    public function trainer(): BelongsTo
    {
        return $this->belongsTo(Trainer::class);
    }
}
