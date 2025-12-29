<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   public function up()
{
    Schema::table('users', function (Blueprint $table) {
        $table->text('visible_password')->nullable(); // nullable in case of old users
    });
}



public function down()
{
    Schema::table('users', function (Blueprint $table) {
        $table->dropColumn('visible_password');
    });
}


};
