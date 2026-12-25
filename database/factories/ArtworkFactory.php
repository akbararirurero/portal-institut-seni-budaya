<?php

namespace Database\Factories;

use App\Models\Artwork;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Artwork>
 */
class ArtworkFactory extends Factory
{
    protected $model = Artwork::class;

    public function definition(): array
    {
        return [
            'title' => ucfirst(fake()->unique()->words(3, true)),
            'slug' => null,
            'creator' => fake()->name(),
            'category' => fake()->randomElement(Artwork::CATEGORIES),
            'year' => fake()->numberBetween(2018, (int) date('Y')),
            'description' => fake()->paragraphs(2, true),
            'image' => 'images/seed/artwork-'.fake()->numberBetween(1, 8).'.svg',
            'status' => 'published',
        ];
    }

    public function draft(): static
    {
        return $this->state(fn () => ['status' => 'draft']);
    }

    public function category(string $category): static
    {
        return $this->state(fn () => ['category' => $category]);
    }
}
