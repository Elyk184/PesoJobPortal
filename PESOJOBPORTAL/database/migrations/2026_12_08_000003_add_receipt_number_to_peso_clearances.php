<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('peso_clearances') && ! Schema::hasColumn('peso_clearances', 'receipt_number')) {
            Schema::table('peso_clearances', function (Blueprint $table) {
                $table->string('receipt_number', 100)->nullable()->after('remarks');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('peso_clearances') && Schema::hasColumn('peso_clearances', 'receipt_number')) {
            Schema::table('peso_clearances', function (Blueprint $table) {
                $table->dropColumn('receipt_number');
            });
        }
    }
};
