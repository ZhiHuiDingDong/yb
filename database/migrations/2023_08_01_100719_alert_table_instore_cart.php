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
        Schema::table('instore_cart', function (Blueprint $table) {
            if (!Schema::hasColumn('instore_cart', 'discountLabel')) {
                $table->string('discountLabel')->nullable(0)->comment('活动标签');
            }
        });
        Schema::table('order_goods', function (Blueprint $table) {
            if (!Schema::hasColumn('order_goods', 'discountLabel')) {
                $table->string('discountLabel')->nullable(0)->comment('活动标签');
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
