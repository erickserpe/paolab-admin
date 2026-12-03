<?php

namespace Tests\Unit;

use App\Models\Farinha;
use App\Models\Fermentacao;
use App\Models\User;
use App\Services\EstatisticasPadaria;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BuscaFermentacaoTest extends TestCase
{
    use RefreshDatabase;

    public function test_busca_por_nome_do_padeiro(): void
    {
        $ana = User::factory()->create(['name' => 'Ana Levain']);
        Fermentacao::factory()->for($ana, 'padeiro')->create();
        Fermentacao::factory(2)->create();

        $this->assertCount(1, Fermentacao::busca('Levain')->get());
    }

    public function test_busca_por_nome_da_farinha(): void
    {
        $centeio = Farinha::factory()->create(['nome' => 'Centeio Escuro']);
        Fermentacao::factory()->for($centeio)->create();
        Fermentacao::factory()->create();

        $this->assertCount(1, Fermentacao::busca('centeio')->get());
    }

    public function test_filtro_por_periodo(): void
    {
        Fermentacao::factory()->create(['data_inicio' => '2026-10-01 08:00']);
        Fermentacao::factory()->create(['data_inicio' => '2026-11-15 08:00']);

        $this->assertCount(1, Fermentacao::busca(null, '2026-11-01', '2026-11-30')->get());
    }

    public function test_busca_sem_resultados(): void
    {
        Fermentacao::factory(3)->create();

        $this->assertCount(0, Fermentacao::busca('inexistente-xyz')->get());
    }

    public function test_classificacao_da_hidratacao(): void
    {
        $this->assertSame('massa firme', EstatisticasPadaria::classificarHidratacao(60));
        $this->assertSame('massa média', EstatisticasPadaria::classificarHidratacao(70));
        $this->assertSame('alta hidratação', EstatisticasPadaria::classificarHidratacao(80));
    }
}
