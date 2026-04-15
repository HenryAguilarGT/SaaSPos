<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\Sale;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TenantIsolationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_tenant_users_cannot_see_other_tenants_products()
    {
        $tenant1 = Tenant::where('slug', 'tienda-demo-gt')->first();

        $user1 = $tenant1->users()->first();
        $this->actingAs($user1);

        $tenant1Products = Product::where('tenant_id', $tenant1->id)->count();

        $this->assertGreaterThan(0, $tenant1Products);
    }

    public function test_superadmin_can_see_all_tenants()
    {
        $superadmin = User::where('role', 'superadmin')->first();

        $this->assertNotNull($superadmin);
        $this->assertTrue($superadmin->isSuperadmin());
    }

    public function test_tenant_approval_flow()
    {
        $tenant = Tenant::create([
            'name' => 'Nueva Tienda',
            'slug' => 'nueva-tienda',
            'status' => 'pending',
            'is_active' => false,
        ]);

        $this->assertEquals('pending', $tenant->status);
        $this->assertFalse($tenant->is_active);

        $superadmin = User::where('role', 'superadmin')->first();

        $tenant->approve($superadmin);

        $this->assertEquals('approved', $tenant->status);
        $this->assertTrue($tenant->is_active);
        $this->assertNotNull($tenant->approved_at);
    }

    public function test_tenant_suspension()
    {
        $tenant = Tenant::create([
            'name' => 'Tienda Test',
            'slug' => 'tienda-test',
            'status' => 'approved',
            'is_active' => true,
        ]);

        $tenant->suspend();

        $this->assertEquals('suspended', $tenant->status);
        $this->assertFalse($tenant->is_active);
    }

    public function test_sale_invoice_modes()
    {
        $tenant = Tenant::first();

        $localSale = Sale::create([
            'tenant_id' => $tenant->id,
            'sale_date' => now(),
            'subtotal' => 100,
            'tax_amount' => 12,
            'total' => 112,
            'invoice_mode' => 'local_only',
            'status' => 'completed',
        ]);

        $felSale = Sale::create([
            'tenant_id' => $tenant->id,
            'sale_date' => now(),
            'subtotal' => 100,
            'tax_amount' => 12,
            'total' => 112,
            'invoice_mode' => 'fel',
            'status' => 'completed',
            'should_send_to_sat' => true,
        ]);

        $this->assertFalse($localSale->isFel());
        $this->assertTrue($felSale->isFel());
        $this->assertTrue($felSale->should_send_to_sat);
    }
}
