<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\ProductRestock;
use App\Models\Supplier;
use App\Models\Tenant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductRestockTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_restock_increases_stock_and_updates_selected_product_fields(): void
    {
        $tenant = Tenant::where('slug', 'tienda-demo-gt')->firstOrFail();
        $user = $tenant->users()->firstOrFail();

        $supplier = Supplier::create([
            'tenant_id' => $tenant->id,
            'name' => 'Proveedor Test',
        ]);

        $product = Product::create([
            'tenant_id' => $tenant->id,
            'supplier_id' => null,
            'name' => 'Producto Test',
            'sku' => 'RESTOCK-01',
            'barcode' => 'RESTOCK-01',
            'cost_price' => 10,
            'price' => 15,
            'incoming_quantity' => 5,
            'is_service' => false,
            'is_active' => true,
        ]);

        $response = $this->actingAs($user)->post(route('restocks.store'), [
            'product_id' => $product->id,
            'supplier_id' => $supplier->id,
            'quantity' => 7,
            'unit_cost_price' => 12.50,
            'unit_sale_price' => 18.00,
            'update_cost_price' => '1',
            'update_sale_price' => '1',
            'update_supplier' => '1',
            'restocked_at' => now()->format('Y-m-d H:i:s'),
            'notes' => 'Ingreso de prueba',
        ]);

        $response->assertRedirect(route('restocks.index'));

        $product->refresh();

        $this->assertSame(12, $product->incoming_quantity);
        $this->assertSame('12.50', $product->cost_price);
        $this->assertSame('18.00', $product->price);
        $this->assertSame($supplier->id, $product->supplier_id);

        $restock = ProductRestock::first();
        $this->assertNotNull($restock);
        $this->assertSame(5, $restock->stock_before);
        $this->assertSame(12, $restock->stock_after);
        $this->assertTrue($restock->updated_cost_price);
        $this->assertTrue($restock->updated_sale_price);
        $this->assertTrue($restock->updated_supplier);
    }
}
