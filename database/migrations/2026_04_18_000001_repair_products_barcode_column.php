<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('products', 'barcode')) {
            Schema::table('products', function (Blueprint $table) {
                $table->string('barcode')->nullable()->after('sku');
            });
        }

        try {
            Schema::table('products', function (Blueprint $table) {
                $table->unique('barcode');
            });
        } catch (\Throwable $e) {
            // Ignore if the unique index already exists.
        }
    }

    public function down(): void
    {
        try {
            Schema::table('products', function (Blueprint $table) {
                $table->dropUnique(['barcode']);
            });
        } catch (\Throwable $e) {
            // Ignore if the unique index does not exist.
        }

        if (Schema::hasColumn('products', 'barcode')) {
            Schema::table('products', function (Blueprint $table) {
                $table->dropColumn('barcode');
            });
        }
    }
};
