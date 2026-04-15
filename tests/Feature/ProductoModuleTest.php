<?php

namespace Tests\Feature;

use App\Models\Categoria;
use App\Models\Producto;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductoModuleTest extends TestCase
{
    use RefreshDatabase;

    public function test_productos_index_requires_auth(): void
    {
        $this->get('/productos')->assertRedirect('/login');
    }

    public function test_productos_index_loads_for_authenticated_user(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->get('/productos')->assertOk();
    }

    public function test_producto_can_be_created(): void
    {
        $user      = User::factory()->create();
        $categoria = Categoria::factory()->create(['estado' => 'activo']);

        $response = $this->actingAs($user)->post('/productos', [
            'nombre'       => 'Mouse Gamer',
            'descripcion'  => 'Ratón óptico 3200 DPI.',
            'precio'       => 45.00,
            'stock'        => 10,
            'categoria_id' => $categoria->id,
        ]);

        $response->assertRedirect('/productos');
        $this->assertDatabaseHas('productos', ['nombre' => 'Mouse Gamer']);
    }

    public function test_producto_store_validates_required_fields(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/productos', [])
            ->assertSessionHasErrors(['nombre', 'precio', 'stock', 'categoria_id']);
    }

    public function test_producto_store_validates_categoria_exists(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/productos', [
            'nombre'       => 'Producto Test',
            'precio'       => 10.00,
            'stock'        => 5,
            'categoria_id' => 99999, // ID que no existe
        ])->assertSessionHasErrors(['categoria_id']);
    }

    public function test_producto_can_be_updated(): void
    {
        $user     = User::factory()->create();
        $producto = Producto::factory()->create(['nombre' => 'Original', 'stock' => 10]);

        $response = $this->actingAs($user)->put("/productos/{$producto->id}", [
            'nombre'       => 'Actualizado',
            'precio'       => 99.99,
            'stock'        => 20,
            'categoria_id' => $producto->categoria_id,
        ]);

        $response->assertRedirect('/productos');
        $this->assertDatabaseHas('productos', ['id' => $producto->id, 'nombre' => 'Actualizado']);
    }

    public function test_producto_can_be_deleted(): void
    {
        $user     = User::factory()->create();
        $producto = Producto::factory()->create();

        $this->actingAs($user)->delete("/productos/{$producto->id}")
            ->assertRedirect('/productos');

        $this->assertDatabaseMissing('productos', ['id' => $producto->id]);
    }

    public function test_producto_image_is_stored_on_create(): void
    {
        Storage::fake('public');

        $user      = User::factory()->create();
        $categoria = Categoria::factory()->create(['estado' => 'activo']);
        $imagen    = UploadedFile::fake()->image('producto.jpg');

        $this->actingAs($user)->post('/productos', [
            'nombre'       => 'Producto con imagen',
            'precio'       => 50.00,
            'stock'        => 5,
            'categoria_id' => $categoria->id,
            'imagen'       => $imagen,
        ])->assertRedirect('/productos');

        $producto = Producto::where('nombre', 'Producto con imagen')->first();
        $this->assertNotNull($producto->imagen);
        Storage::disk('public')->assertExists($producto->imagen);
    }

    public function test_productos_pdf_can_be_generated(): void
    {
        $user = User::factory()->create();
        Producto::factory()->create();

        $this->actingAs($user)
            ->get(route('productos.reporte.pdf'))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }

    public function test_productos_excel_can_be_generated(): void
    {
        $user = User::factory()->create();
        Producto::factory()->create(['nombre' => 'Producto Excel']);

        $response = $this->actingAs($user)
            ->get(route('productos.reporte.excel'));

        $response
            ->assertOk()
            ->assertHeader('content-type', 'application/vnd.ms-excel; charset=UTF-8');

        $this->assertStringContainsString(
            'attachment; filename="productos-',
            (string) $response->headers->get('content-disposition')
        );
        $response->assertSeeText('Producto Excel');
    }
}
