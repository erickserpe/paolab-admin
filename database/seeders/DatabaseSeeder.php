<?php

namespace Database\Seeders;

use App\Models\AvaliacaoSensorial;
use App\Models\Farinha;
use App\Models\Fermentacao;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // Usuários fixos para testar o painel (senha: password)
        $admin = User::factory()->admin()->create([
            'name' => 'Admin PaoLab',
            'email' => 'admin@paolab.test',
        ]);

        $erick = User::factory()->create([
            'name' => 'Erick Padeiro',
            'email' => 'padeiro@paolab.test',
        ]);

        $padeiros = User::factory(4)->create()->push($erick);

        // Farinhas de referência
        $farinhas = collect([
            ['nome' => 'Tipo 1 Orgânica', 'tipo' => 'Trigo branca', 'teor_proteina' => 11.5, 'observacoes' => 'Boa para pão de forma e baguete.'],
            ['nome' => 'Integral Moída na Pedra', 'tipo' => 'Trigo integral', 'teor_proteina' => 13.0, 'observacoes' => 'Absorve mais água: subir hidratação.'],
            ['nome' => 'Centeio Escuro', 'tipo' => 'Centeio', 'teor_proteina' => 9.5, 'observacoes' => 'Pouco glúten, massa pegajosa.'],
            ['nome' => 'Tipo 00 Italiana', 'tipo' => 'Trigo branca', 'teor_proteina' => 12.5, 'observacoes' => 'Pizza napolitana e focaccia.'],
            ['nome' => 'Espelta Integral', 'tipo' => 'Espelta', 'teor_proteina' => 14.0, 'observacoes' => null],
        ])->map(fn (array $dados) => Farinha::create($dados));

        // Fermentações de cada padeiro + avaliações cruzadas
        foreach ($padeiros as $padeiro) {
            Fermentacao::factory(3)
                ->for($padeiro, 'padeiro')
                ->state(fn () => ['farinha_id' => $farinhas->random()->id])
                ->create()
                ->each(function (Fermentacao $fermentacao) use ($padeiros, $admin) {
                    $avaliadores = $padeiros->concat([$admin])->random(2);
                    foreach ($avaliadores as $avaliador) {
                        AvaliacaoSensorial::factory()
                            ->for($fermentacao)
                            ->for($avaliador, 'autor')
                            ->create();
                    }
                });
        }
    }
}
