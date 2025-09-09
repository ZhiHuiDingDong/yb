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
            if (!Schema::hasColumn('table_type', 'queueSwitch')) {
                $table->integer('queueSwitch')->default(0);
                $table->integer('queueMinutes')->default(0);
                $table->integer('reserveSwitch')->default(0);
                $table->integer('orderDishes')->default(0);
                $table->decimal('reserveMoney', 10, 2)->default(0);
            }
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
