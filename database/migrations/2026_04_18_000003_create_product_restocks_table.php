<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_restocks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->onDelete('cascade');
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->foreignId('supplier_id')->constrained()->onDelete('restrict');
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->unsignedInteger('quantity');
            $table->decimal('unit_cost_price', 10, 2);
            $table->decimal('unit_sale_price', 10, 2);
            $table->unsignedInteger('stock_before');
            $table->unsignedInteger('stock_after');
            $table->decimal('cost_price_before', 10, 2);
            $table->decimal('cost_price_after', 10, 2);
            $table->decimal('sale_price_before', 10, 2);
            $table->decimal('sale_price_after', 10, 2);
            $table->foreignId('supplier_before_id')->nullable()->constrained('suppliers')->nullOnDelete();
            $table->foreignId('supplier_after_id')->nullable()->constrained('suppliers')->nullOnDelete();
            $table->boolean('updated_cost_price')->default(false);
            $table->boolean('updated_sale_price')->default(false);
            $table->boolean('updated_supplier')->default(false);
            $table->timestamp('restocked_at');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['tenant_id', 'restocked_at']);
            $table->index(['product_id', 'restocked_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_restocks');
    }
};
