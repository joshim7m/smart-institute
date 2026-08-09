<?php

namespace Database\Factories;

use App\Models\WebCourse;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<WebCourse>
 */
class WebCourseFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => fake()->unique()->sentence(3),
            'slug' => fake()->unique()->slug(3),
            'description' => fake()->paragraphs(2, true),
            'duration' => fake()->randomElement(['3 months', '6 months', '1 year']),
            'image' => 'courses/'.fake()->md5().'.jpg',
            'is_active' => true,
        ];
    }

    public function active(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => true,
        ]);
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }
}
