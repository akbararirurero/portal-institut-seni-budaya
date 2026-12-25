<?php

namespace Database\Factories;

use App\Models\Facility;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Facility>
 */
class FacilityFactory extends Factory
{
    protected $model = Facility::class;

    public function definition(): array
    {
        return [
            'name' => 'Fasilitas '.ucfirst(fake()->unique()->words(2, true)),
            'slug' => null,
            'description' => fake()->paragraph(),
            'image' => 'images/seed/facility-'.fake()->numberBetween(1, 4).'.svg',
        ];
    }
}
