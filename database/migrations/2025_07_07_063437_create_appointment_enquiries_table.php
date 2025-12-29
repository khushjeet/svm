<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up()
{
    Schema::create('appointment_enquiries', function (Blueprint $table) {
        $table->id();
        $table->string('guardian_name');
        $table->string('child_name');
        $table->string('mobile_number');
        $table->string('whatsapp_number')->nullable();
        $table->integer('child_age');
        $table->string('guardian_email')->nullable();
        $table->text('message')->nullable();
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('appointment_enquiries');
    }
};
