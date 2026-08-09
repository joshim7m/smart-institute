<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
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
    ];

    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
        ];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }
}
