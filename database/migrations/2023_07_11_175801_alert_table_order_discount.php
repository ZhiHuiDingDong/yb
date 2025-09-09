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
        Schema::table('order_discount', function (Blueprint $table) {
            if (!Schema::hasColumn('order_discount', 'storeId')) {
                $table->integer('storeId')->default(0);
            }
            if (!Schema::hasColumn('order_discount', 'userId')) {
            $table->integer('userId')->default(0);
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
