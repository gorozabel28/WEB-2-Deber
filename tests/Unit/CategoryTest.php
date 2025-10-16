<?php

namespace Tests\Unit;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\Category;
use App\Models\Product;

class CategoryTest extends TestCase
{
    use RefreshDatabase;

    #[\PHPUnit\Framework\Attributes\Test]
    public function una_categoria_tiene_muchos_productos()
    {
        $category = Category::create(['name' => 'Tecnología', 'description' => 'Productos tecnológicos']);
        
        $product1 = Product::create([
            'name' => 'Laptop',
            'price' => 999.99,
            'category_id' => $category->id
        ]);

        $product2 = Product::create([
            'name' => 'Mouse',
            'price' => 19.99,
            'category_id' => $category->id
        ]);

        // Verificar que los productos están en la colección
        $this->assertTrue($category->products->contains($product1));
        $this->assertTrue($category->products->contains($product2));

        // Verificar relación inversa
        $this->assertEquals('Tecnología', $product1->category->name);
        $this->assertEquals('Tecnología', $product2->category->name);
        
    }
}
