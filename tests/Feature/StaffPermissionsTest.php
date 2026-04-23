<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use App\Models\Supplier;
use App\Models\TenantFelConfig;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StaffPermissionsTest extends TestCase
{
    use RefreshDatabase;

    protected User $staff;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
        $this->staff = User::where('role', 'staff')->firstOrFail();
    }

    public function test_staff_cannot_access_fel_configuration(): void
    {
        $felConfig = TenantFelConfig::where('tenant_id', $this->staff->tenant_id)->firstOrFail();

        $this->actingAs($this->staff)
            ->get(route('fel-configs.index'))
            ->assertForbidden();

        $this->actingAs($this->staff)
            ->get(route('fel-configs.edit', $felConfig))
            ->assertForbidden();
    }

    public function test_staff_cannot_manage_products_or_restocks(): void
    {
        $product = Product::where('tenant_id', $this->staff->tenant_id)->firstOrFail();

        $this->actingAs($this->staff)
            ->get(route('products.create'))
            ->assertForbidden();

        $this->actingAs($this->staff)
            ->get(route('products.edit', $product))
            ->assertForbidden();

        $this->actingAs($this->staff)
            ->delete(route('products.destroy', $product))
            ->assertForbidden();

        $this->actingAs($this->staff)
            ->get(route('restocks.create'))
            ->assertForbidden();

        $this->actingAs($this->staff)
            ->get(route('restocks.index'))
            ->assertForbidden();
    }

    public function test_staff_cannot_manage_suppliers(): void
    {
        $supplier = Supplier::create([
            'tenant_id' => $this->staff->tenant_id,
            'name' => 'Proveedor Demo',
            'address' => 'Zona 4',
            'phone' => '5555-5555',
            'nit' => '1234567-8',
            'contact_name' => 'Encargado',
        ]);

        $this->actingAs($this->staff)
            ->get(route('suppliers.index'))
            ->assertForbidden();

        $this->actingAs($this->staff)
            ->get(route('suppliers.create'))
            ->assertForbidden();

        $this->actingAs($this->staff)
            ->get(route('suppliers.edit', $supplier))
            ->assertForbidden();

        $this->actingAs($this->staff)
            ->delete(route('suppliers.destroy', $supplier))
            ->assertForbidden();
    }

    public function test_staff_cannot_delete_customers_or_sales(): void
    {
        $customer = Customer::where('tenant_id', $this->staff->tenant_id)->firstOrFail();
        $sale = Sale::create([
            'tenant_id' => $this->staff->tenant_id,
            'customer_id' => $customer->id,
            'sale_date' => now(),
            'subtotal' => 100,
            'tax_amount' => 12,
            'total' => 112,
            'invoice_mode' => 'local_only',
            'status' => 'completed',
        ]);

        $this->actingAs($this->staff)
            ->delete(route('customers.destroy', $customer))
            ->assertForbidden();

        $this->actingAs($this->staff)
            ->delete(route('sales.destroy', $sale))
            ->assertForbidden();
    }

    public function test_staff_still_can_manage_customers_except_delete(): void
    {
        $this->actingAs($this->staff)
            ->post(route('customers.store'), [
                'name' => 'Cliente Staff',
                'nit' => '1234567K',
                'address' => 'Zona 1',
            ])
            ->assertRedirect(route('customers.index'));

        $customer = Customer::where('tenant_id', $this->staff->tenant_id)
            ->where('name', 'Cliente Staff')
            ->firstOrFail();

        $this->actingAs($this->staff)
            ->put(route('customers.update', $customer), [
                'name' => 'Cliente Staff Editado',
                'nit' => '1234567K',
                'address' => 'Zona 2',
            ])
            ->assertRedirect(route('customers.index'));

        $this->assertDatabaseHas('customers', [
            'id' => $customer->id,
            'name' => 'Cliente Staff Editado',
            'address' => 'Zona 2',
        ]);
    }
}
