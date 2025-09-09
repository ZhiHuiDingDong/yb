<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('table_type', function (Blueprint $table) {
                $table->string('serialNum')->default(0);
                $table->string('waitTime')->default(0);
                $table->integer('minNum')->default(0);
                $table->integer('maxNum')->default(0);
                $table->integer('orderswitch')->default(0);
                $table->decimal('earnest',10,2)->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
};
