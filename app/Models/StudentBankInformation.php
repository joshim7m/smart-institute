<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentBankInformation extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'bank_name',
        'branch_name',
        'account_holder',
        'account_number',
        'routing_number',
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }
}
