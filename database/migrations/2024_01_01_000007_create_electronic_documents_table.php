<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('electronic_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->onDelete('cascade');
            $table->foreignId('sale_id')->constrained()->onDelete('cascade');
            $table->string('provider');
            $table->string('document_type', 20)->default('FACT');
            $table->text('request_xml')->nullable();
            $table->text('response_raw')->nullable();
            $table->string('uuid', 100)->nullable();
            $table->string('series', 20)->nullable();
            $table->unsignedBigInteger('number')->nullable();
            $table->timestamp('certified_at')->nullable();
            $table->enum('status', ['pending', 'certified', 'failed'])->default('pending');
            $table->string('error_code', 10)->nullable();
            $table->text('error_message')->nullable();
            $table->timestamps();

            $table->index(['tenant_id', 'status']);
            $table->index(['uuid']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('electronic_documents');
    }
};
