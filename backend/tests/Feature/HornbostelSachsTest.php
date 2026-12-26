<?php

namespace Tests\Feature;

use App\Models\HornbostelSachsLevel;
use App\Models\HornbostelSachsSuffix;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class HornbostelSachsTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_endpoints_list_levels_and_compute_cumulative_description(): void
    {
        $root = HornbostelSachsLevel::create([
            'parent_id' => null,
            'code' => '1',
            'name' => 'Idiofones',
            'description' => 'Corpo próprio vibra.',
            'depth' => 1,
        ]);

        $child = HornbostelSachsLevel::create([
            'parent_id' => $root->id,
            'code' => '11',
            'name' => 'Idiofones percutidos',
            'description' => 'Postos a vibrar por percussão.',
            'depth' => 2,
        ]);

        $this->getJson('/api/classification/levels')
            ->assertOk()
            ->assertJsonCount(1, 'levels')
            ->assertJsonPath('levels.0.code', '1');

        $this->getJson("/api/classification/levels/{$child->id}")
            ->assertOk()
            ->assertJsonPath('level.cumulative_description', "Corpo próprio vibra.\nPostos a vibrar por percussão.")
            ->assertJsonPath('level.ancestors.0.code', '1');
    }

    public function test_admin_endpoints_require_sanctum_authentication(): void
    {
        $this->postJson('/api/admin/classification/levels', [
            'name' => 'Teste',
            'description' => 'Desc',
        ])->assertUnauthorized();
    }

    public function test_admin_can_create_edit_suggest_code_and_delete_levels_with_child_protection(): void
    {
        Sanctum::actingAs(User::factory()->create());

        // Sugestão de código na raiz
        $this->getJson('/api/admin/classification/levels/next-code')
            ->assertOk()
            ->assertJsonPath('code', '1');

        // Cria raiz (1), filho (11), neto (111) e bisneto (111.1)
        $rootResp = $this->postJson('/api/admin/classification/levels', [
            'name' => 'Idiofones',
            'description' => 'Descrição raiz.',
        ])->assertCreated()->assertJsonPath('level.code', '1');

        $rootId = $rootResp->json('level.id');

        $childResp = $this->postJson('/api/admin/classification/levels', [
            'parent_id' => $rootId,
            'name' => 'Percutidos',
            'description' => 'Descrição nível 2.',
        ])->assertCreated()->assertJsonPath('level.code', '11');

        $childId = $childResp->json('level.id');

        $grandResp = $this->postJson('/api/admin/classification/levels', [
            'parent_id' => $childId,
            'name' => 'Diretos',
            'description' => 'Descrição nível 3.',
        ])->assertCreated()->assertJsonPath('level.code', '111');

        $grandId = $grandResp->json('level.id');

        // Após 3 dígitos (111), deve sugerir ponto: 111.1
        $this->getJson("/api/admin/classification/levels/next-code?parent_id={$grandId}")
            ->assertOk()
            ->assertJsonPath('code', '111.1');

        $leafResp = $this->postJson('/api/admin/classification/levels', [
            'parent_id' => $grandId,
            'name' => 'Bastões',
            'description' => 'Descrição nível 4.',
        ])->assertCreated()->assertJsonPath('level.code', '111.1');

        $leafId = $leafResp->json('level.id');

        // Editar o nível pai atualiza automaticamente a descrição cumulativa do subnível
        $this->putJson("/api/admin/classification/levels/{$rootId}", [
            'code' => '1',
            'name' => 'Idiofones',
            'description' => 'Descrição raiz atualizada.',
        ])->assertOk();

        $this->getJson("/api/classification/levels/{$leafId}")
            ->assertOk()
            ->assertJsonPath(
                'level.cumulative_description',
                "Descrição raiz atualizada.\nDescrição nível 2.\nDescrição nível 3.\nDescrição nível 4."
            );

        // Não permite excluir nível que possui subníveis
        $this->deleteJson("/api/admin/classification/levels/{$grandId}")
            ->assertStatus(422)
            ->assertJsonValidationErrors(['level']);

        // Permite excluir folha
        $this->deleteJson("/api/admin/classification/levels/{$leafId}")
            ->assertOk();

        $this->assertDatabaseMissing('hornbostel_sachs_levels', ['id' => $leafId]);
    }

    public function test_admin_can_create_edit_and_delete_suffixes_with_hyphen_normalization(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $level = HornbostelSachsLevel::create([
            'parent_id' => null,
            'code' => '3',
            'name' => 'Cordofones',
            'description' => 'Cordas tensionadas.',
            'depth' => 1,
        ]);

        // Envia sem hífen ("71") e o backend normaliza para "-71"
        $createResp = $this->postJson('/api/admin/classification/suffixes', [
            'level_id' => $level->id,
            'code' => '71',
            'name' => 'Friccionado por arco',
            'description' => 'Tocado com arco.',
        ])->assertCreated()->assertJsonPath('suffix.code', '-71');

        $suffixId = $createResp->json('suffix.id');

        $this->putJson("/api/admin/classification/suffixes/{$suffixId}", [
            'code' => '-71',
            'name' => 'Com arco friccionado',
            'description' => 'Descrição atualizada.',
        ])->assertOk()->assertJsonPath('suffix.name', 'Com arco friccionado');

        $this->deleteJson("/api/admin/classification/suffixes/{$suffixId}")
            ->assertOk();

        $this->assertNull(HornbostelSachsSuffix::find($suffixId));
    }
}
