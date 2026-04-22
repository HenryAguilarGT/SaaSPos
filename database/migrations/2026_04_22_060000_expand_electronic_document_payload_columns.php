<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement('ALTER TABLE electronic_documents MODIFY request_xml MEDIUMTEXT NULL');
        DB::statement('ALTER TABLE electronic_documents MODIFY response_raw MEDIUMTEXT NULL');
        DB::statement('ALTER TABLE electronic_documents MODIFY error_message MEDIUMTEXT NULL');
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE electronic_documents MODIFY request_xml TEXT NULL');
        DB::statement('ALTER TABLE electronic_documents MODIFY response_raw TEXT NULL');
        DB::statement('ALTER TABLE electronic_documents MODIFY error_message TEXT NULL');
    }
};
