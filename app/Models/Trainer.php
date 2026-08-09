<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Trainer extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'trade_id',
        'qualification',
        'joining_date',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'joining_date' => 'date',
            'is_active' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function trade(): BelongsTo
    {
        return $this->belongsTo(Trade::class);
    }

    public function detail(): HasOne
    {
        return $this->hasOne(TrainerDetail::class);
    }

    public function certificates(): HasMany
    {
        return $this->hasMany(TrainerCertificate::class);
    }

    public function bankInformation(): HasOne
    {
        return $this->hasOne(TrainerBankInformation::class);
    }
}
