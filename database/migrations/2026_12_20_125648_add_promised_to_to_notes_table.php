<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Who a promise was made to: yourself or someone else.
     */
    public function up(): void
    {
        Schema::table('notes', function (Blueprint $table) {
            $table->string('promised_to', 80)->nullable()->after('place');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('notes', function (Blueprint $table) {
            $table->dropColumn('promised_to');
        });
    }
};
