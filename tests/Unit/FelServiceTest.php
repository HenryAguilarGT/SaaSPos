<?php

namespace Tests\Unit;

use App\Models\Sale;
use App\Models\Tenant;
use App\Models\TenantFelConfig;
use App\Services\Fel\EcofacturaXmlBuilder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FelServiceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_xml_generation_for_fel_sale()
    {
        $tenant = Tenant::where('slug', 'tienda-demo-gt')->first();

        $felConfig = TenantFelConfig::create([
            'tenant_id' => $tenant->id,
            'provider' => 'ecofactura',
            'cliente' => 'TEST_CLIENT',
            'usuario' => 'TEST_USER',
            'clave' => 'TEST_PASS',
            'base_url' => 'http://pruebas.ecofactura.com.gt:8080',
            'environment' => 'test',
            'is_active' => true,
        ]);

        $customer = $tenant->customers()->first();

        $sale = Sale::create([
            'tenant_id' => $tenant->id,
            'customer_id' => $customer->id,
            'sale_date' => now(),
            'subtotal' => 100,
            'tax_amount' => 12,
            'total' => 112,
            'invoice_mode' => 'fel',
            'status' => 'completed',
        ]);

        $sale->items()->create([
            'tenant_id' => $tenant->id,
            'description' => 'Cerveza Nacional',
            'qty' => 2,
            'unit_price' => 50,
            'line_total' => 100,
        ]);

        $builder = new EcofacturaXmlBuilder($felConfig, $sale);
        $xml = $builder->build();

        $this->assertStringContainsString('<stdTWS xmlns="FEL">', $xml);
        $this->assertStringContainsString('<TipTrnCod>FACT</TipTrnCod>', $xml);
        $this->assertStringContainsString('<TrnNum>'.$sale->id.'</TrnNum>', $xml);
        $this->assertStringContainsString('<TrnBenConNIT>'.preg_replace('/[^0-9A-Za-z]/', '', $customer->nit), $xml);
        $this->assertStringContainsString('<TrnEFACECliNom>'.$customer->name, $xml);
        $this->assertStringContainsString('<stdTWS.stdTWSCIt.stdTWSDIt>', $xml);
    }

    public function test_fel_service_can_be_configured()
    {
        $tenant = Tenant::first();

        $felConfig = TenantFelConfig::create([
            'tenant_id' => $tenant->id,
            'provider' => 'ecofactura',
            'cliente' => 'CLIENT_TEST',
            'usuario' => 'USER_TEST',
            'clave' => 'PASS_TEST',
            'base_url' => 'http://test.ecofactura.com.gt',
            'environment' => 'test',
            'is_active' => true,
        ]);

        $this->assertEquals('ecofactura', $felConfig->provider);
        $this->assertEquals('test', $felConfig->environment);
        $this->assertTrue($felConfig->is_active);
    }
}
