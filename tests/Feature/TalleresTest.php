<?php

namespace Tests\Feature;

use App\Models\Taller;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TalleresTest extends TestCase
{
    use RefreshDatabase;

    public function test_el_listado_publico_responde_200(): void
    {
        $taller = Taller::factory()->create();

        $this->get(route('publico.talleres'))->assertOk()->assertSee($taller->nombre);
    }

    public function test_el_alta_web_guarda_un_taller_valido(): void
    {
        $datos = Taller::factory()->raw();

        $this->post(route('talleres.store'), $datos)
            ->assertRedirect(route('talleres.index'))->assertSessionHasNoErrors();

        $this->assertDatabaseHas('talleres', ['nombre' => $datos['nombre'], 'docente_id' => $datos['docente_id']]);
    }

    public function test_el_listado_de_la_api_responde_200(): void
    {
        $taller = Taller::factory()->create();

        $this->getJson(route('api.talleres.index'))->assertOk()
            ->assertJsonPath('0.id', $taller->id)
            ->assertJsonPath('0.docente.id', $taller->docente_id);
    }

    public function test_el_detalle_de_un_taller_inexistente_responde_404(): void
    {
        Taller::factory()->create();

        $this->getJson(route('api.talleres.show', 999999))->assertNotFound();
    }

    public function test_el_alta_valida_por_api_responde_201(): void
    {
        $datos = Taller::factory()->raw();

        $this->postJson(route('api.talleres.store'), $datos)->assertCreated()
            ->assertJsonPath('nombre', $datos['nombre'])
            ->assertJsonPath('cupos_disponibles', $datos['cupo']);

        $this->assertDatabaseHas('talleres', ['nombre' => $datos['nombre']]);
    }

    public function test_el_alta_invalida_por_api_responde_422(): void
    {
        $datos = Taller::factory()->raw(['cupo' => 31, 'categoria' => 'Fotografía']);

        $this->postJson(route('api.talleres.store'), $datos)->assertUnprocessable()
            ->assertJsonValidationErrors(['cupo', 'categoria']);

        $this->assertDatabaseCount('talleres', 0);
    }
}
