<?php

namespace Database\Factories;

use App\Models\Habitat;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Habitat>
 */
class HabitatFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'id' => fake()->uuid(), 
            'name' => fake()->name(), 
            'location' => fake()->address(), 
            'description' => fake()->catchPhrase(), 
            'capacity' => mt_rand(10, 50), 
            'status' => fake()->randomElement(['Operational', 'Maintenance', 'Quarantine']), 
            'note' => fake()->sentence(5),
        ];
    }
}
