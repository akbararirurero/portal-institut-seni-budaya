<?php

namespace Database\Factories;

use App\Models\StudyProgram;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StudyProgram>
 */
class StudyProgramFactory extends Factory
{
    protected $model = StudyProgram::class;

    public function definition(): array
    {
        return [
            'name' => 'Program Studi '.ucfirst(fake()->unique()->words(2, true)),
            'slug' => null,
            'description' => fake()->paragraphs(2, true),
            'image' => 'images/seed/program-'.fake()->numberBetween(1, 4).'.svg',
        ];
    }
}
