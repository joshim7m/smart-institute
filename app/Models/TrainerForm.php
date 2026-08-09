<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TrainerForm extends Model
{
    use HasFactory;

    protected $fillable = [
        'trade_id',
        'name',
        'phone',
        'email',
        'address',
        'qualification',
        'experience',
        'date_of_birth',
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
