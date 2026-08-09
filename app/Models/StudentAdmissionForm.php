<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentAdmissionForm extends Model
{
    use HasFactory;

    protected $fillable = [
        'trade_id',
        'name',
        'name_bn',
        'father_name',
        'father_bn',
        'mother_name',
        'mother_bn',
        'address',
        'date_of_birth',
        'religion',
        'nationality',
        'guardian_mobile',
        'nid',
        'photo_path',
        'nid_path',
        'signature_path',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
        ];
    }

    public function trade(): BelongsTo
    {
        return $this->belongsTo(Trade::class);
    }
}
