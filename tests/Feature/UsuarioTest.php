<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UsuarioTest extends TestCase
{
    use RefreshDatabase;

    public function test_somente_admin_acessa_gestao_de_usuarios(): void
    {
        $this->actingAs(User::factory()->create())->get(route('usuarios.index'))->assertForbidden();
        $this->actingAs(User::factory()->admin()->create())->get(route('usuarios.index'))->assertOk();
    }

    public function test_admin_promove_padeiro(): void
    {
        $padeiro = User::factory()->create();

        $this->actingAs(User::factory()->admin()->create())
            ->patch(route('usuarios.papel', $padeiro));

        $this->assertTrue($padeiro->fresh()->isAdmin());
    }
}
