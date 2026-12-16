<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('issued_clearances') && ! Schema::hasColumn('issued_clearances', 'applicant_name')) {
            Schema::table('issued_clearances', function (Blueprint $table) {
                $table->string('applicant_name')->nullable();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('issued_clearances') && Schema::hasColumn('issued_clearances', 'applicant_name')) {
            Schema::table('issued_clearances', function (Blueprint $table) {
                $table->dropColumn('applicant_name');
            });
        }
    }
};
