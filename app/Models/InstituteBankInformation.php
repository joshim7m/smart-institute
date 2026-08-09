<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InstituteBankInformation extends Model
{
    use HasFactory;

    protected $fillable = [
        'institute_id',
        'bank_name',
        'branch_name',
        'account_holder',
        'account_number',
        'routing_number',
    ];

    public function institute(): BelongsTo
    {
        return $this->belongsTo(Institute::class);
    }
}
