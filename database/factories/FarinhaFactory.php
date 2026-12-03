<?php

namespace Database\Factories;

use App\Models\Farinha;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Farinha>
 */
class FarinhaFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nome' => 'Farinha '.fake()->unique()->word().' '.fake()->numberBetween(1, 999),
            'tipo' => fake()->randomElement(Farinha::TIPOS),
            'teor_proteina' => fake()->randomFloat(1, 9, 15),
            'observacoes' => fake()->optional()->sentence(),
        ];
    }
}
