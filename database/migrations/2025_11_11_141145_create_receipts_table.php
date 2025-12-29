<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up(): void
{
    Schema::create('receipts', function (Blueprint $table) {
        $table->id();
        $table->foreignId('student_id')->constrained('students')->onDelete('cascade');
        $table->string('admission_number')->nullable();
        $table->unsignedBigInteger('created_by')->nullable(); // optional: user id who created
        $table->json('fees')->nullable(); // stores the fees payload as JSON
        $table->decimal('total_amount', 12, 2)->default(0);
        $table->string('status')->default('generated'); // e.g. generated, printed, refunded etc.
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('receipts');
    }
};
