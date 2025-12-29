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

Schema::create('sclasses', function (Blueprint $table) {
    $table->id();
    $table->string('class_name_in_words'); // Class name
    $table->string('class_name_in_number'); // Class code
    $table->string('class_code'); // Teacher name
    $table->integer('no_of_students'); // Maximum number of students
    $table->string('no_of_subject'); // Teacher's mobile number
    $table->timestamps(); // Created at and updated at
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sclasses');
    }
};
