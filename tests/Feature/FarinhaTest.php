<?php

namespace Tests\Feature;

use App\Models\Farinha;
use App\Models\Fermentacao;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FarinhaTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_cadastra_farinha(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post(route('farinhas.store'), [
            'nome' => 'Tipo 1 Orgânica',
            'tipo' => 'Trigo branca',
            'teor_proteina' => 11.5,
        ])->assertRedirect(route('farinhas.index'));

        $this->assertDatabaseHas('farinhas', ['nome' => 'Tipo 1 Orgânica']);
    }

    public function test_validacao_do_formulario_de_farinha(): void
    {
        $admin = User::factory()->admin()->create();
        Farinha::factory()->create(['nome' => 'Repetida']);

        $this->actingAs($admin)->post(route('farinhas.store'), [
            'nome' => 'Repetida',
            'tipo' => 'Inventada',
            'teor_proteina' => 50,
        ])->assertSessionHasErrors(['nome', 'tipo', 'teor_proteina']);

        $this->assertDatabaseCount('farinhas', 1);
    }

    public function test_padeiro_nao_pode_cadastrar_farinha(): void
    {
        $padeiro = User::factory()->create();

        $this->actingAs($padeiro)->get(route('farinhas.create'))->assertForbidden();
        $this->actingAs($padeiro)->post(route('farinhas.store'), [
            'nome' => 'Qualquer', 'tipo' => 'Centeio', 'teor_proteina' => 10,
        ])->assertForbidden();
    }

    public function test_farinha_em_uso_nao_pode_ser_excluida(): void
    {
        $admin = User::factory()->admin()->create();
        $fermentacao = Fermentacao::factory()->create();

        $this->actingAs($admin)
            ->delete(route('farinhas.destroy', $fermentacao->farinha))
            ->assertSessionHas('erro');

        $this->assertModelExists($fermentacao->farinha);
    }

    public function test_admin_exclui_farinha_sem_uso(): void
    {
        $admin = User::factory()->admin()->create();
        $farinha = Farinha::factory()->create();

        $this->actingAs($admin)->delete(route('farinhas.destroy', $farinha))
            ->assertRedirect(route('farinhas.index'));

        $this->assertModelMissing($farinha);
    }
}
