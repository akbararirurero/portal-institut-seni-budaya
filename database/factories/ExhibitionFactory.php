<?php

namespace Database\Factories;

use App\Models\Exhibition;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Exhibition>
 */
class ExhibitionFactory extends Factory
{
    protected $model = Exhibition::class;

    public function definition(): array
    {
        return [
            'title' => ucfirst(fake()->unique()->words(3, true)),
            'slug' => null,
            'theme' => ucfirst(fake()->words(3, true)),
            'description' => fake()->paragraphs(2, true),
            'location' => 'Galeri Utama Institut Seni dan Budaya',
            'start_date' => now()->addDays(10)->toDateString(),
            'end_date' => now()->addDays(25)->toDateString(),
            'poster' => 'images/seed/poster-'.fake()->numberBetween(1, 6).'.svg',
            'status' => 'published',
        ];
    }

    public function draft(): static
    {
        return $this->state(fn () => ['status' => 'draft']);
    }

    public function ongoing(): static
    {
        return $this->state(fn () => [
            'start_date' => now()->subDays(3)->toDateString(),
            'end_date' => now()->addDays(7)->toDateString(),
        ]);
    }

    public function completed(): static
    {
        return $this->state(fn () => [
            'start_date' => now()->subDays(30)->toDateString(),
            'end_date' => now()->subDays(10)->toDateString(),
        ]);
    }
}
