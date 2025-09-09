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
        Schema::table('table_reserve_order', function (Blueprint $table) {
            if (!Schema::hasColumn('table_reserve_order', 'autoReceive')) {
                $table->integer('autoReceive')->default(0);
            }
            if (!Schema::hasColumn('table_reserve_order', 'changeBeforState')) {
                $table->integer('changeBeforState')->default(0);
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
