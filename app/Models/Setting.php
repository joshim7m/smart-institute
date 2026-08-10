<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'name',
        'value',
    ];

    public static function value(string $name, ?string $default = null): ?string
    {
        return static::where('name', $name)->value('value') ?? $default;
    }

    public static function profile(): array
    {
        $values = static::pluck('value', 'name');

        return [
            'name' => $values->get('site_name', 'Smart Institute'),
            'logo' => $values->get('site_logo') ?: null,
            'favicon' => $values->get('site_favicon') ?: null,
            'copyright' => $values->get('copyright_text') ?: null,
            'phone' => $values->get('site_phone') ?: null,
            'email' => $values->get('site_email') ?: null,
            'address' => $values->get('site_address') ?: null,
            'website' => $values->get('site_website') ?: null,
            'detail' => [
                'description' => $values->get('site_description') ?: null,
                'established_date' => $values->get('site_established_date') ?: null,
                'registration_number' => $values->get('registration_number') ?: null,
            ],
        ];
    }
}
