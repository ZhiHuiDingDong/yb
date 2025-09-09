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
        Schema::table('order_index', function (Blueprint $table) {
            if (!Schema::hasColumn('order_index', 'costomPayId')) {
                $table->integer('costomPayId')->default(0);
            }
        });
        Schema::table('statistics_order', function (Blueprint $table) {
            if (!Schema::hasColumn('statistics_order', 'costomPayId')) {
                $table->integer('costomPayId')->default(0);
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
