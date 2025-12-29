<?php


    use Illuminate\Database\Migrations\Migration;
    use Illuminate\Database\Schema\Blueprint;
    use Illuminate\Support\Facades\Schema;

    return new class extends Migration
    {
        public function up(): void
        {
            Schema::create('payments', function (Blueprint $table) {
                $table->id();
                $table->foreignId('student_id')->constrained('students')->onDelete('cascade');
                $table->string('payment_mode');
                $table->date('payment_date'); // Add payment_date column
                $table->string('check_no')->nullable();
                $table->string('bank_name')->nullable();
                $table->string('branch_name')->nullable();
                $table->string('branch_acc_holder_name')->nullable();
                $table->string('transation_id')->nullable();
                $table->decimal('amount', 10, 2);
                $table->string('remark')->nullable();
                $table->timestamps();


            });
        }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments_tables');
    }
};
