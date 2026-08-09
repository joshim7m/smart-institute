<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Institute extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'phone',
        'email',
        'address',
        'logo',
        'website',
    ];

    public function detail(): HasOne
    {
        return $this->hasOne(InstituteDetail::class);
    }

    public function bankInformation(): HasOne
    {
        return $this->hasOne(InstituteBankInformation::class);
    }

    public function legalDocuments(): HasMany
    {
        return $this->hasMany(InstituteLegalDocument::class);
    }
}
