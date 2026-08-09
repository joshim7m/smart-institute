<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TrainerBankInformation extends Model
{
    use HasFactory;

    protected $fillable = [
        'trainer_id',
        'account_holder',
        'bank_name',
        'account_number',
        'routing_number',
        'branch_name',
    ];

    public function trainer(): BelongsTo
    {
        return $this->belongsTo(Trainer::class);
    }
}
