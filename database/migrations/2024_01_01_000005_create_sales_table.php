<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sales', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->onDelete('cascade');
            $table->foreignId('customer_id')->nullable()->constrained()->onDelete('set null');
            $table->timestamp('sale_date');
            $table->decimal('subtotal', 10, 2);
            $table->decimal('tax_amount', 10, 2)->default(0);
            $table->decimal('total', 10, 2);
            $table->enum('status', ['completed', 'cancelled', 'refunded'])->default('completed');
            $table->enum('invoice_mode', ['local_only', 'fel'])->default('local_only');
            $table->boolean('should_send_to_sat')->default(false);
            $table->timestamp('sent_to_sat_at')->nullable();
            $table->timestamps();

            $table->index(['tenant_id', 'sale_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sales');
    }
};
