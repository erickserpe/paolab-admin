<?php

namespace Database\Factories;

use App\Models\Farinha;
use App\Models\Fermentacao;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Fermentacao>
 */
class FermentacaoFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'farinha_id' => Farinha::factory(),
            'data_inicio' => fake()->dateTimeBetween('-60 days', 'now'),
            'hidratacao_percentual' => fake()->randomFloat(1, 60, 85),
            'temperatura_ambiente' => fake()->randomFloat(1, 16, 30),
            'tempo_fermentacao_horas' => fake()->randomFloat(1, 4, 48),
            'observacoes' => fake()->optional()->sentence(),
        ];
    }
}
