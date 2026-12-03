<?php

namespace Database\Factories;

use App\Models\AvaliacaoSensorial;
use App\Models\Fermentacao;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AvaliacaoSensorial>
 */
class AvaliacaoSensorialFactory extends Factory
{
    public function definition(): array
    {
        return [
            'fermentacao_id' => Fermentacao::factory(),
            'user_id' => User::factory(),
            'nota_sabor' => fake()->numberBetween(1, 5),
            'nota_textura' => fake()->numberBetween(1, 5),
            'nota_aroma' => fake()->numberBetween(1, 5),
            'comentario' => fake()->optional()->sentence(),
        ];
    }
}
