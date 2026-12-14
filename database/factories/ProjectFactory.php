<?php

namespace Database\Factories;

use App\Models\Project;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Project>
 */
class ProjectFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->sentence(3);

        return [
            'title' => $title,
            'slug' => Str::slug($title).'-'.fake()->unique()->randomNumber(4),
            'sub_title' => fake()->sentence(5),
            'featured_image' => 'projects/featured/sample.jpg',
            'tag' => ['Branding', 'Web'],
            'year' => (int) fake()->year(),
            'gallery' => ['projects/gallery/g1.jpg'],
            'description' => fake()->paragraph(),
            'is_highlight' => false,
            'is_featured' => false,
        ];
    }

    public function highlighted(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_highlight' => true,
        ]);
    }

    public function featured(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_featured' => true,
        ]);
    }
}
