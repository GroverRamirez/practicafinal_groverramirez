<?php

namespace Tests\Feature;

use App\Models\Categoria;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoriaModuleTest extends TestCase
{
    use RefreshDatabase; // Reinicia la BD en cada prueba

    public function test_categorias_index_requires_auth(): void
    {
        $response = $this->get('/categorias');
        $response->assertRedirect('/login');
    }

    public function test_categorias_index_loads_for_authenticated_user(): void
    {
        $user = User::factory()->create();
        $response = $this->actingAs($user)->get('/categorias');
        $response->assertOk();
    }

    public function test_categories_can_be_searched(): void
    {
        $user = User::factory()->create();
        Categoria::factory()->create(['nombre' => 'Teclados']);
        Categoria::factory()->create(['nombre' => 'Monitores']);

        $response = $this
            ->actingAs($user)
            ->get('/categorias?buscar=Teclados');

        $response
            ->assertOk()
            ->assertSeeText('Teclados')
            ->assertDontSeeText('Monitores');
    }

    public function test_categoria_can_be_created(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/categorias', [
            'nombre'      => 'Impresoras',
            'descripcion' => 'Impresoras láser e inkjet.',
        ]);

        $response->assertRedirect('/categorias');
        $this->assertDatabaseHas('categorias', ['nombre' => 'Impresoras', 'estado' => 'activo']);
    }

    public function test_categoria_store_validates_required_fields(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/categorias', []);

        $response->assertSessionHasErrors(['nombre', 'descripcion']);
    }

    public function test_categoria_can_be_updated(): void
    {
        $user      = User::factory()->create();
        $categoria = Categoria::factory()->create(['nombre' => 'Original', 'estado' => 'activo']);

        $response = $this->actingAs($user)->put("/categorias/{$categoria->id}", [
            'nombre'      => 'Actualizado',
            'descripcion' => 'Nueva descripción.',
            'estado'      => 'inactivo',
        ]);

        $response->assertRedirect('/categorias');
        $this->assertDatabaseHas('categorias', ['id' => $categoria->id, 'nombre' => 'Actualizado']);
    }

    public function test_categoria_can_be_deleted(): void
    {
        $user      = User::factory()->create();
        $categoria = Categoria::factory()->create();

        $response = $this->actingAs($user)->delete("/categorias/{$categoria->id}");

        $response->assertRedirect('/categorias');
        $this->assertDatabaseMissing('categorias', ['id' => $categoria->id]);
    }

    public function test_categories_pdf_can_be_generated(): void
    {
        $user = User::factory()->create();
        Categoria::factory()->create();

        $response = $this
            ->actingAs($user)
            ->get(route('categorias.reporte.pdf'));

        $response
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }

    public function test_categories_excel_can_be_generated(): void
    {
        $user = User::factory()->create();
        Categoria::factory()->create(['nombre' => 'Categoria Excel']);

        $response = $this
            ->actingAs($user)
            ->get(route('categorias.reporte.excel'));

        $response
            ->assertOk()
            ->assertHeader('content-type', 'application/vnd.ms-excel; charset=UTF-8');

        $this->assertStringContainsString(
            'attachment; filename="categorias-',
            (string) $response->headers->get('content-disposition')
        );
        $response->assertSeeText('Categoria Excel');
    }
}
