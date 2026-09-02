<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Trade extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'code',
        'duration',
        'cycle',
        'start_date',
        'end_date',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'is_active' => 'boolean',
        ];
    }

    public function tradeDetail(): HasOne
    {
        return $this->hasOne(TradeDetail::class);
    }

    public function trainer(): HasOne
    {
        return $this->hasOne(Trainer::class, 'trade_id');
    }

    public function students(): HasMany
    {
        return $this->hasMany(Student::class);
    }

    public function admissionForms(): HasMany
    {
        return $this->hasMany(StudentAdmissionForm::class);
    }

    public function trainerForms(): HasMany
    {
        return $this->hasMany(TrainerForm::class);
    }

    public function bankForms(): HasMany
    {
        return $this->hasMany(StudentBankInformationForm::class);
    }
}
