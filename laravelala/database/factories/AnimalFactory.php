<?php

namespace Database\Factories;

use App\Models\Model;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Habitat;
use App\Models\Animal;
/**
 * @extends Factory<Model>
 */
class AnimalFactory extends Factory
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
            'habitat_id' => Habitat::getRandom(),
            'name' => fake()->name(), 
            'birth_date' => fake()->date(), 
            'arrival_date' => fake()->date(),
            'status' => fake()->randomElement(['Active', 'Inactive', 'Diseased']), 
            'gender' => fake()->randomElement(['Male', 'Female']), 
            'note' => fake()->sentence(5),
            'weight' => fake()->randomFloat(2, 1000, 9999.99)
        ];
    }
}
