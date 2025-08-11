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
        Schema::table('diaries', function (Blueprint $table) {
            // $table->unsignedBigInteger('user_id'); // Add the column
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }


    /**
     * Reverse the migrations.
     */
   public function down()
    {
        Schema::table('diaries', function (Blueprint $table) {
            $table->dropForeign(['user_id']); // Drop the foreign key first
            $table->dropColumn('user_id');    // Then drop the column
        });
    }
};
