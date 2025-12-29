<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up(): void {
    Schema::table('fee_structures', function (Blueprint $table) {
        $table->string('location_size')->nullable()->comment('Stores location or size information')->after('fee_type');
    });
}

public function down(): void {
    Schema::table('fee_structures', function (Blueprint $table) {
        $table->dropColumn('location_size');
    });
}

};
