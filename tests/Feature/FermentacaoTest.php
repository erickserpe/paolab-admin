<?php

namespace Tests\Feature;

use App\Models\Farinha;
use App\Models\Fermentacao;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FermentacaoTest extends TestCase
{
    use RefreshDatabase;

    private function dadosValidos(array $extra = []): array
    {
        return [
            'farinha_id' => Farinha::factory()->create()->id,
            'data_inicio' => now()->subHour()->format('Y-m-d H:i'),
            'hidratacao_percentual' => 75,
            'temperatura_ambiente' => 24,
            'tempo_fermentacao_horas' => 12,
            ...$extra,
        ];
    }

    public function test_padeiro_registra_fornada_com_foto(): void
    {
        Storage::fake('public');
        $padeiro = User::factory()->create();

        $this->actingAs($padeiro)->post(route('fermentacoes.store'), $this->dadosValidos([
            'foto' => UploadedFile::fake()->image('pao.jpg', 800, 600),
        ]))->assertRedirect();

        $fermentacao = Fermentacao::first();
        $this->assertEquals($padeiro->id, $fermentacao->user_id);
        Storage::disk('public')->assertExists($fermentacao->foto_path);
    }

    public function test_arquivo_que_nao_e_imagem_e_rejeitado(): void
    {
        Storage::fake('public');

        $this->actingAs(User::factory()->create())
            ->post(route('fermentacoes.store'), $this->dadosValidos([
                'foto' => UploadedFile::fake()->create('virus.pdf', 100, 'application/pdf'),
            ]))->assertSessionHasErrors('foto');

        $this->assertDatabaseCount('fermentacoes', 0);
    }

    public function test_padeiro_nao_edita_fornada_de_outro(): void
    {
        $fermentacao = Fermentacao::factory()->create();
        $outro = User::factory()->create();

        $this->actingAs($outro)->get(route('fermentacoes.edit', $fermentacao))->assertForbidden();
        $this->actingAs($outro)->delete(route('fermentacoes.destroy', $fermentacao))->assertForbidden();
        $this->assertModelExists($fermentacao);
    }

    public function test_admin_pode_excluir_qualquer_fornada_e_a_foto_e_apagada(): void
    {
        Storage::fake('public');
        $caminho = UploadedFile::fake()->image('pao.jpg')->store('fermentacoes', 'public');
        $fermentacao = Fermentacao::factory()->create(['foto_path' => $caminho]);

        $this->actingAs(User::factory()->admin()->create())
            ->delete(route('fermentacoes.destroy', $fermentacao))
            ->assertRedirect(route('fermentacoes.index'));

        $this->assertModelMissing($fermentacao);
        Storage::disk('public')->assertMissing($caminho);
    }

    public function test_padeiro_nao_avalia_a_propria_fornada(): void
    {
        $fermentacao = Fermentacao::factory()->create();

        $this->actingAs($fermentacao->padeiro)
            ->post(route('avaliacoes.store', $fermentacao), ['nota_sabor' => 5, 'nota_textura' => 5, 'nota_aroma' => 5])
            ->assertForbidden();
    }

    public function test_outro_padeiro_avalia_uma_unica_vez(): void
    {
        $fermentacao = Fermentacao::factory()->create();
        $avaliador = User::factory()->create();
        $notas = ['nota_sabor' => 4, 'nota_textura' => 5, 'nota_aroma' => 3];

        $this->actingAs($avaliador)->post(route('avaliacoes.store', $fermentacao), $notas)->assertRedirect();
        $this->actingAs($avaliador)->post(route('avaliacoes.store', $fermentacao), $notas)->assertForbidden();

        $this->assertDatabaseCount('avaliacoes_sensoriais', 1);
    }
}
