<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentBankInformationForm extends Model
{
    use HasFactory;

    protected $fillable = [
        'trade_id',
        'student_name',
        'phone',
        'nid',
        'bank_name',
        'branch_name',
        'account_holder',
        'account_number',
        'routing_number',
    ];

    public function trade(): BelongsTo
    {
        return $this->belongsTo(Trade::class);
    }
}
