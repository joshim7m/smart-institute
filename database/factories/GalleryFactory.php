<?php

namespace Database\Factories;

use App\Models\Gallery;
use App\Models\GalleryCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Gallery>
 */
class GalleryFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(3),
            'image' => 'gallery/'.fake()->md5().'.jpg',
            'description' => fake()->sentence(),
            'category_id' => GalleryCategory::factory(),
        ];
    }
}
