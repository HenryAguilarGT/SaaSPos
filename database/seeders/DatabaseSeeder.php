<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Product;
use App\Models\Tenant;
use App\Models\TenantFelConfig;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $superadmin = User::create([
            'name' => 'Superadmin',
            'email' => 'admin@saaspos.gt',
            'password' => bcrypt('password'),
            'role' => 'superadmin',
            'tenant_id' => null,
        ]);

        $tenant1 = Tenant::create([
            'name' => 'Tienda Demo Guatemala',
            'slug' => 'tienda-demo-gt',
            'status' => 'approved',
            'nit' => '1234567-8',
            'legal_name' => 'Demo Store S.A.',
            'trade_name' => 'Tienda Demo',
            'address' => 'Ciudad de Guatemala',
            'establishment_code' => '1',
            'is_active' => true,
            'approved_at' => now(),
            'approved_by' => $superadmin->id,
        ]);

        $tenantAdmin1 = User::create([
            'name' => 'Admin Tienda Demo',
            'email' => 'admin@tiendademo.gt',
            'password' => bcrypt('password'),
            'role' => 'tenant_admin',
            'tenant_id' => $tenant1->id,
        ]);

        User::create([
            'name' => 'Cajero Tienda Demo',
            'email' => 'cajero@tiendademo.gt',
            'password' => bcrypt('password'),
            'role' => 'staff',
            'tenant_id' => $tenant1->id,
        ]);

        Product::create([
            'tenant_id' => $tenant1->id,
            'name' => 'Cerveza Nacional',
            'sku' => 'SKU-001',
            'price' => 8.50,
            'is_active' => true,
        ]);

        Product::create([
            'tenant_id' => $tenant1->id,
            'name' => 'Cerveza Importada',
            'sku' => 'SKU-002',
            'price' => 12.00,
            'is_active' => true,
        ]);

        Product::create([
            'tenant_id' => $tenant1->id,
            'name' => 'Refresco',
            'sku' => 'SKU-003',
            'price' => 5.00,
            'is_active' => true,
        ]);

        $customer1 = Customer::create([
            'tenant_id' => $tenant1->id,
            'name' => 'Juan Pérez',
            'nit' => '12345678-9',
            'address' => 'Zona 10, Guatemala',
        ]);

        Customer::create([
            'tenant_id' => $tenant1->id,
            'name' => 'María García',
            'nit' => '9876543-2',
            'address' => 'Zona 14, Guatemala',
        ]);

        TenantFelConfig::create([
            'tenant_id' => $tenant1->id,
            'provider' => 'ecofactura',
            'cliente' => 'TEST_CLIENT',
            'usuario' => 'TEST_USER',
            'clave' => 'TEST_PASS',
            'base_url' => 'http://pruebas.ecofactura.com.gt:8080',
            'environment' => 'test',
            'is_active' => true,
        ]);

        $tenant2 = Tenant::create([
            'name' => 'Restaurante El Sabor',
            'slug' => 'restaurante-el-sabor',
            'status' => 'pending',
            'nit' => '8765432-1',
            'legal_name' => 'El Sabor S.A.',
            'trade_name' => 'Restaurante El Sabor',
            'address' => 'Antigua Guatemala',
            'establishment_code' => '1',
            'is_active' => false,
        ]);

        User::create([
            'name' => 'Admin Restaurante',
            'email' => 'admin@elsabor.gt',
            'password' => bcrypt('password'),
            'role' => 'tenant_admin',
            'tenant_id' => $tenant2->id,
        ]);

        echo "Seeded:\n";
        echo "- Superadmin: admin@saaspos.gt / password\n";
        echo "- Tenant Demo: admin@tiendademo.gt / password\n";
        echo "- Tenant Pendiente: admin@elsabor.gt / password\n";
    }
}
