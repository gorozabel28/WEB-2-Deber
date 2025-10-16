<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\Category;

class ProductTest extends TestCase
{
    use RefreshDatabase;

    #[\PHPUnit\Framework\Attributes\Test]
    public function crear_producto_sin_datos_requeridos_da_error_de_validacion()
    {
        $response = $this->postJson('/api/products', []); // Enviamos vacío
        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['name', 'price', 'category_id']);
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function store_crea_producto_correctamente()
    {
        $category = Category::create(['name' => 'Electrónica']);

        $data = [
            'name' => 'Teclado',
            'price' => 49.99,
            'category_id' => $category->id
        ];

        $response = $this->postJson('/api/products', $data);

        $response->assertStatus(201);
        $this->assertDatabaseHas('products', $data);
    }
}
