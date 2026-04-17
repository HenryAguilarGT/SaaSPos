<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('barcode')->nullable()->unique()->after('sku');
            $table->decimal('cost_price', 10, 2)->default(0)->after('barcode');
            $table->unsignedInteger('incoming_quantity')->default(0)->after('cost_price');
            $table->boolean('is_service')->default(false)->after('incoming_quantity');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropUnique(['barcode']);
            $table->dropColumn(['barcode', 'cost_price', 'incoming_quantity', 'is_service']);
        });
    }
};
