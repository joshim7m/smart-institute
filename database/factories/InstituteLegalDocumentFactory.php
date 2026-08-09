<?php

namespace Database\Factories;

use App\Models\Institute;
use App\Models\InstituteLegalDocument;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<InstituteLegalDocument>
 */
class InstituteLegalDocumentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'institute_id' => Institute::factory(),
            'document_name' => fake()->words(3, true),
            'file_path' => 'institute-documents/'.fake()->md5().'.pdf',
        ];
    }
}
