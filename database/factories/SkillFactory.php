<?php

namespace Database\Factories;

use App\Models\Skill;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Skill>
 */
class SkillFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name'     => ucfirst($this->faker->unique()->word()),
            'category' => $this->faker->randomElement(['Backend', 'Frontend', 'Database', 'Tools']),
            'level'    => $this->faker->numberBetween(60, 100),
        ];
    }
}
