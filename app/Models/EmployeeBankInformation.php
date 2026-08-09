<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EmployeeBankInformation extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'bank_name',
        'branch_name',
        'account_holder',
        'account_number',
        'routing_number',
    ];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }
}
